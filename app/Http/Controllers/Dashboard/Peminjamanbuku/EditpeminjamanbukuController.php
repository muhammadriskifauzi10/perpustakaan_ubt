<?php

namespace App\Http\Controllers\Dashboard\Peminjamanbuku;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Laporan;
use App\Models\Peminjamandetail;
use App\Models\Peminjamman;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;

class EditpeminjamanbukuController extends Controller
{
    public function show($id)
    {
        $id = decrypt($id);

        if (!Peminjamman::where('id', $id)->exists()) {
            abort(404);
        }

        $peminjammanbuku = Peminjamman::where('id', $id)->first();
        $data = [
            'judul' => 'Detail Peminjaman Buku',
            'peminjammanbuku' => $peminjammanbuku
        ];

        return view('contents.dashboard.peminjamanbuku.detail', $data);
    }
    public function datatabledetailpeminjamanbuku()
    {
        $no_identitas = request()->input('no_identitas');
        $minDate = request()->input('min');
        $maxDate = request()->input('max');
        $status = request()->input('status');

        $detailpeminjamanbuku = Peminjamandetail::when($minDate && $maxDate, function ($query) use ($minDate, $maxDate) {
            $query->whereDate('tanggal_pinjam', '>=', $minDate)
                ->whereDate('tanggal_pinjam', '<=', $maxDate);
        })
            ->when(!is_null($status), function ($query) use ($status) {
                if ($status == 0) {
                    return $query->where('status', 0);
                } elseif ($status == 1) {
                    return $query->where('status', 1);
                } elseif ($status == 2) {
                    return $query->where('status', 2);
                }
            })
            ->where('no_identitas', (int)$no_identitas)
            ->orderBy('created_at', 'DESC')
            ->get();

        $output = [];
        $no = 1;
        foreach ($detailpeminjamanbuku as $row) {
            $tanggalSekarang = Carbon::now();
            $tanggalKembali = Carbon::parse($row->tanggal_kembali);

            if ($row->status == 1) {
                $status = "<span class='badge bg-warning'>Dipinjam</span>";
            } elseif ($row->status == 2) {
                $status = "<span class='badge bg-success'>Dikembalikan</span>";
            } else {
                $status = "<span class='badge bg-danger'>Dibatalkan</span>";
            }

            if ($tanggalSekarang->greaterThan($tanggalKembali)) {
                // Hitung selisih hari terlambat
                $selisihHari = $tanggalKembali->diffInDays($tanggalSekarang);
                $terlambat = "Terlambat " . $selisihHari . " Hari";
                if ($row->status == 1) {
                    $aksi = '
                    <div class="d-flex align-items-center justify-content-center gap-1">
                        <button type="button" class="btn btn-success" style="width: 130px;" onclick="pengembalianbuku(' . $row->id . ')">
                            Pengembalian
                        </button>
                        <button type="button" class="btn btn-danger" style="width: 130px;" onclick="perpanjangpengembalianbuku(' . $row->id . ')">
                            Perpanjang
                        </button>
                    </div>
                    ';
                } else {
                    $aksi = '';
                }

                $total_bayar = 1000 * $selisihHari;
            } else {
                $terlambat = 'Belum Terlambat';
                if ($row->status == 1) {
                    $aksi = '
                        <div class="d-flex align-items-center gap-1">
                            <button type="button" class="btn btn-success" style="width: 130px;" onclick="pengembalianbuku(' . $row->id . ')">
                                Pengembalian
                            </button>
                            <button type="button" class="btn btn-danger" style="width: 130px;" onclick="batalkanpeminjamanbuku(' . $row->id . ')">
                                Batalkan
                            </button>
                        </div>
                        ';
                } else {
                    $aksi = '';
                }

                $total_bayar = 0;
            }

            $output[] = [
                'no' => $no++,
                'judul_buku' => $row->bukus->judul,
                'tanggal_pinjam' => Carbon::parse($row->tanggal_pinjam)->format('Y-m-d'),
                'tanggal_kembali' => Carbon::parse($row->tanggal_kembali)->format('Y-m-d'),
                'tanggal_pengembalian_buku' => $row->tanggal_pengembalian_buku ? Carbon::parse($row->tanggal_pengembalian_buku)->format('Y-m-d') : '-',
                'status' => $status,
                'denda' => "Rp. " . number_format($total_bayar, '0', '.', '.'),
                'total_bayar' => "Rp. " . number_format($row->total_bayar, '0', '.', '.'),
                'terlambat' => $terlambat,
                'aksi' => $aksi,
            ];
        }
        return response()->json([
            'data' => $output
        ]);
    }
    public function confirmpengembalianbuku()
    {
        try {
            if (request()->ajax()) {
                $id = htmlspecialchars(request()->input('id', true));

                if (Peminjamandetail::where('id', $id)->exists()) {
                    DB::transaction(function () use ($id) {
                        $detailpeminjamanbuku = Peminjamandetail::where('id', $id)->first();
                        $buku_detail = Buku::where('id', $detailpeminjamanbuku->buku_id)->first();

                        // detail peminjaman buku
                        $tanggalSekarang = Carbon::now();
                        $tanggalKembali = Carbon::parse($detailpeminjamanbuku->tanggal_kembali);

                        // Memeriksa apakah tanggal sekarang lebih besar dari tanggal kembali
                        if ($tanggalSekarang->greaterThan($tanggalKembali)) {
                            // Hitung selisih hari terlambat
                            $selisihHari = $tanggalKembali->diffInDays($tanggalSekarang);
                            $terlambat = $selisihHari;
                            $total_bayar = 1000 * $selisihHari;
                        } else {
                            $terlambat = 0;
                            $total_bayar = 0;
                        }

                        Peminjamandetail::where('id', $id)->update([
                            'tanggal_pengembalian_buku' => date('Y-m-d'),
                            'status' => 2,
                            'denda' => $total_bayar,
                            'total_bayar' => $total_bayar,
                            'terlambat' => $terlambat,
                        ]);

                        // buku
                        Buku::where('isbn', $buku_detail->isbn)->update([
                            'buku_dipinjam' => $buku_detail->buku_dipinjam - 1
                        ]);

                        // laporan
                        $laporan = new Laporan();
                        $laporan->no_identitas = $detailpeminjamanbuku->no_identitas;
                        $laporan->buku_id = $detailpeminjamanbuku->buku_id;
                        $laporan->tanggal_pinjam = $detailpeminjamanbuku->tanggal_pinjam;
                        $laporan->tanggal_kembali = $detailpeminjamanbuku->tanggal_kembali;
                        $laporan->tanggal_pengembalian_buku = date('Y-m-d');
                        $laporan->denda = $total_bayar;
                        $laporan->total_bayar = $total_bayar;
                        $laporan->terlambat = $terlambat;
                        $laporan->save();
                    });

                    return response()->json([
                        'status' => 200,
                        'message' => 'Buku berhasil dikembalikan'
                    ]);
                } else {
                    return response()->json([
                        'status' => 404,
                        'message' => 'Opps, terjadi kesalahan'
                    ]);
                }
            } else {
                return response()->json([
                    'status' => 404,
                    'message' => 'Opps, terjadi kesalahan'
                ]);
            }
        } catch (Exception $e) {
            return response()->json([
                'status' => 404,
                'message' => 'Opps, terjadi kesalahan'
            ]);
        }
    }
    public function confirmperpanjangpengembalianbuku()
    {
        try {
            if (request()->ajax()) {
                $id = htmlspecialchars(request()->input('id', true));

                if (Peminjamandetail::where('id', $id)->exists()) {
                    DB::transaction(function () use ($id) {
                        $detailpeminjamanbuku = Peminjamandetail::where('id', $id)->first();

                        // detail peminjaman buku
                        $tanggalSekarang = Carbon::now();
                        $tanggalKembali = Carbon::parse($detailpeminjamanbuku->tanggal_kembali);

                        // Memeriksa apakah tanggal sekarang lebih besar dari tanggal kembali
                        if ($tanggalSekarang->greaterThan($tanggalKembali)) {
                            // Hitung selisih hari terlambat
                            $selisihHari = $tanggalKembali->diffInDays($tanggalSekarang);
                            $terlambat = $selisihHari;
                            $total_bayar = 1000 * $selisihHari;
                        } else {
                            $terlambat = 0;
                            $total_bayar = 0;
                        }

                        $tanggalpinjam = date('Y-m-d');
                        Peminjamandetail::where('id', $id)->update([
                            'tanggal_pinjam' => date('Y-m-d'),
                            'tanggal_kembali' => date('Y-m-d', strtotime($tanggalpinjam . ' +7 days')),
                            'status' => 1,
                            'denda' => 0,
                            'total_bayar' => 0,
                            'terlambat' => 0,
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);

                        // laporan
                        $laporan = new Laporan();
                        $laporan->no_identitas = $detailpeminjamanbuku->no_identitas;
                        $laporan->buku_id = $detailpeminjamanbuku->buku_id;
                        $laporan->tanggal_pinjam = $detailpeminjamanbuku->tanggal_pinjam;
                        $laporan->tanggal_kembali = $detailpeminjamanbuku->tanggal_kembali;
                        $laporan->tanggal_pengembalian_buku = date('Y-m-d');
                        $laporan->denda = $total_bayar;
                        $laporan->total_bayar = $total_bayar;
                        $laporan->terlambat = $terlambat;
                        $laporan->save();
                    });

                    return response()->json([
                        'status' => 200,
                        'message' => 'Buku berhasil diperpanjang'
                    ]);
                } else {
                    return response()->json([
                        'status' => 404,
                        'message' => 'Opps, terjadi kesalahan'
                    ]);
                }
            } else {
                return response()->json([
                    'status' => 404,
                    'message' => 'Opps, terjadi kesalahan'
                ]);
            }
        } catch (Exception $e) {
            return response()->json([
                'status' => 404,
                'message' => 'Opps, terjadi kesalahan'
            ]);
        }
    }
}
