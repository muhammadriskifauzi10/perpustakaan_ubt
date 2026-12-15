<?php

namespace App\Http\Controllers\Dashboard\Peminjamanbuku;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Peminjamandetail;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class MainController extends Controller
{
    public function index()
    {
        $data = [
            'judul' => 'Tambah Peminjaman Buku'
        ];

        return view('contents.dashboard.peminjamanbuku.main', $data);
    }
    public function datatablepeminjamanbuku()
    {
        $dari_tanggal = request()->input('dari_tanggal');
        $sampai_tanggal = request()->input('sampai_tanggal');
        $no_identitas = request()->input('no_identitas');
        $status = request()->input('status');

        $peminjamanbuku = Peminjaman::with(['detail.buku', 'user'])
            ->when($dari_tanggal && $sampai_tanggal, function ($query) use ($dari_tanggal, $sampai_tanggal) {
                $query->whereDate('tanggal_pinjam', '>=', $dari_tanggal)
                    ->whereDate('tanggal_pinjam', '<=', $sampai_tanggal);
            })
            ->when($no_identitas !== "Filter NIDN/NIM", function ($query) use ($no_identitas) {
                $query->where('no_identitas', $no_identitas);
            })
            ->when($status !== "Filter Status", function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->orderBy('no_transaksi', 'DESC')
            ->get();

        $output = [];
        foreach ($peminjamanbuku as $row) {
            // Tanggal pengembalian
            $tanggal_kembali = $row->tanggal_kembali
                ? Carbon::parse($row->tanggal_kembali)->format('d-m-Y')
                : '-';

            if ($row->status == 1) {

                $tanggalSekarang = Carbon::now()->startOfDay();
                $tanggalKembali = Carbon::parse($row->tanggal_kembali)->startOfDay();

                $terlambat = $tanggalSekarang->greaterThan($tanggalKembali)
                    ? $tanggalKembali->diffInDays($tanggalSekarang)
                    : 0;

                $denda = $terlambat > 0 ? 3000 + (($terlambat - 1) * 1000) : 0;

                $btn1 = '
                    <button type="button" class="btn btn-danger fw-bold d-flex align-items-center justify-content-center" data-bs-toggle="tooltip" title="Batalkan Peminjaman" style="width: 40px;" onclick="onCancel(' . $row->id . ')">
                        <i class="fa fa-times"></i>
                    </button>';

                $btn2 = '
                    <button type="button" class="btn btn-success fw-bold d-flex align-items-center justify-content-center" data-bs-toggle="tooltip" title="Pengembalian Peminjaman" style="width: 40px;" onclick="onReturn(' . $row->id . ', ' . $denda . ')">
                        <i class="fa fa-undo"></i>
                    </button>';

                $status = '
                <div class="text-left">
                    Belum Dikembalikan<br>
                    Operator: ' . $row->user?->name . '<br>
                    Tanggal dibuat: ' . Carbon::parse($row->created_at)->format('Y/m/d H:i') . '
                </div>
                ';
            } else if ($row->status == 2) {
                $btn1 = '';
                $btn2 = '';

                $status = '
                <div class="text-left">
                    Sudah dikembalikan<br>
                    Operator: ' . $row->user_return?->name . '<br>
                    Tanggal dikembalikan: ' . Carbon::parse($row->return_date)->format('Y/m/d H:i') . '
                </div>
                ';

                $denda = '
                <div class="text-left">
                    <small>Denda Asli: RP. ' . number_format($row->denda_real, '0', '.', '.') . '</small>
                    <br>
                    Dibayarkan: RP. ' . number_format($row->denda_edit, '0', '.', '.') . '
                </div>
                ';
            } else {
                $btn1 = '';
                $btn2 = '';

                $status = '
                <div class="text-left">
                    Dibatalkan<br>
                    Operator: ' . $row->user_cancel?->name . '<br>
                    Tanggal dibatalkan: ' . Carbon::parse($row->cancel_date)->format('Y/m/d H:i') . '
                </div>
                ';

                $denda = 0;
            }

            $aksi = '
                <div class="d-flex align-items-center justify-content-center gap-1">
                    ' . $btn1 . '
                    ' . $btn2 . '
                    <button type="button" class="btn btn-info fw-bold d-flex align-items-center justify-content-center details-control"
                        data-detail="' . e($row->no_transaksi) . '" data-bs-toggle="tooltip" title="Detail Peminjaman" style="width: 40px;">
                        <i class="fa fa-eye"></i>
                    </button>
                </div>
            ';

            // Total buku yang dipinjam
            $totalBuku = $row->detail->sum('jumlah_buku');

            // Tanggal peminjaman
            $tanggal_pinjam = $row->tanggal_pinjam
                ? Carbon::parse($row->tanggal_pinjam)->format('d-m-Y H:i')
                : '-';

            $output[] = [
                'aksi' => $aksi,
                'no_transaksi' => $row->no_transaksi,
                'tanggal_pinjam' => $tanggal_pinjam,
                'nama' => ucwords($row->name),
                'identifier' => $row->identifier,
                'pinjam' => $totalBuku . ' Buku',
                'tanggal_kembali' => $tanggal_kembali,
                'denda' => $denda,
                'status' => $status,
            ];
        }

        return response()->json([
            'data' => $output
        ]);
    }
    public function tambah()
    {
        $token = $_COOKIE['si-dara-token'] ?? null;
        $response = Http::withToken($token)->get(
            'https://sidara.ubtsu.ac.id/api/users_with_profiles',
            ['with_trashed' => 1]
        );
        if (!$response->successful()) {
            echo 'Api get Users Gagal, coba reload ulang!';
        }
        $datauser = $response->json();

        $user = collect($datauser['data'] ?? [])
            ->whereIn('type', [1, 2, 3])
            ->values()
            ->all();

        $data = [
            'judul' => 'Tambah Peminjaman Buku',
            'user' => $user
        ];

        return view('contents.dashboard.peminjamanbuku.tambahdata', $data);
    }
    public function create()
    {
        if (request()->ajax()) {
            $tanggal_pengembalian = request()->input('tanggal_pengembalian');
            $user = request()->input('user');
            $buku = request()->input('buku');
            $jumlah_buku = request()->input('jumlah_buku');

            if (count($buku) !== count($jumlah_buku)) {
                return response()->json([
                    'status' => 422,
                    'message' => 'Jumlah buku dan detail jumlah tidak sesuai',
                    'icon' => 'warning',
                ]);
            }

            foreach ($buku as $index => $buku_id) {
                $daftarbuku = Buku::find($buku_id);

                if (!$daftarbuku) {
                    return response()->json([
                        'status' => 422,
                        'message' => 'Data buku tidak ditemukan',
                        'icon' => 'warning',
                    ]);
                }

                $jumlah = (int) $jumlah_buku[$index];

                if ($jumlah > $daftarbuku->jumlah_buku) {
                    return response()->json([
                        'status' => 422,
                        'message' => 'Jumlah buku ' . $daftarbuku->title . ' hanya tersedia sebanyak: ' . $daftarbuku->jumlah_buku,
                        'icon' => 'warning',
                    ]);
                }
            }

            try {
                DB::beginTransaction();
                // data user
                $token = $_COOKIE['si-dara-token'] ?? null;
                $response = Http::withToken($token)->get(
                    'https://sidara.ubtsu.ac.id/api/users_with_profiles',
                    ['with_trashed' => 1]
                );
                if (!$response->successful()) {
                    return response()->json([
                        'status' => 500,
                        'message' => 'Api get Users Gagal',
                        'icon' => 'error',
                    ]);
                }
                $datauser = collect($response->json('data', []))
                    ->where('identifier', $user)
                    ->values();

                // validasi
                if (!$datauser) {
                    return response()->json([
                        'status' => 400,
                        'message' => 'Maaf, Anda bukan karyawan',
                        'icon' => 'info',
                    ]);
                }

                $tanggal = Carbon::now();

                $transaksiTerakhir = Peminjaman::whereDate('created_at', $tanggal->toDateString())
                    ->orderBy('no_transaksi', 'DESC')
                    ->first();

                $urutan = $transaksiTerakhir
                    ? (int) substr($transaksiTerakhir->no_transaksi, 6) + 1
                    : 1;

                $no_transaksi = $tanggal->format('dmy') . str_pad($urutan, 6, '0', STR_PAD_LEFT);

                // Simpan data peminjaman
                Peminjaman::create([
                    'no_transaksi' => $no_transaksi,
                    'identifier' => $datauser[0]['identifier'],
                    'name' => $datauser[0]['name'],
                    'no_hp' => $datauser[0]['phone'],
                    'email' => $datauser[0]['email'],
                    'unit_id' => $datauser[0]['unit_id'],
                    'type' => $datauser[0]['type'],
                    'tanggal_pinjam' => now(),
                    'tanggal_kembali' => $tanggal_pengembalian,
                    'operator_id' => auth()->user()->id
                ]);

                foreach ($buku as $index => $buku_id) {
                    $jumlah = (int) $jumlah_buku[$index];

                    Peminjamandetail::create([
                        'no_transaksi' => $no_transaksi,
                        'buku_id' => $buku_id,
                        'jumlah_buku' => $jumlah,
                    ]);

                    Buku::where('id', $buku_id)->update([
                        'jumlah_buku' => DB::raw("jumlah_buku - $jumlah"),
                        'buku_dipinjam' => DB::raw("buku_dipinjam + $jumlah"),
                    ]);
                }
                DB::commit();
                return response()->json([
                    'status' => 200,
                    'message' => 'Peminjaman buku berhasil disimpan!',
                    'icon' => 'success',
                ]);
            } catch (Exception $e) {
                DB::rollBack();
                return response()->json([
                    'status' => 500,
                    'message' => $e->getMessage(),
                    'icon' => 'error',
                ]);
            }
        }
    }
    public function detail()
    {
        if (request()->ajax()) {
            $no_transaksi = request()->input('no_transaksi');

            $peminjaman = Peminjaman::with('detail.buku')
                ->where('no_transaksi', $no_transaksi)
                ->first();

            if (!$peminjaman) {
                return response()->json([
                    'error' => 'Data peminjaman tidak ditemukan.'
                ], 404);
            }

            $dataBuku = [];

            foreach ($peminjaman->detail as $index => $row) {
                $dataBuku[] = '
                <tr>
                    <td class="text-left">' . e($row->buku->title ?? '-') . '</td>
                    <td class="text-center">' . (int) $row->jumlah_buku . '</td>
                </tr>
            ';
            }

            $html = '
            <div class="p-3">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover table-sm mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>NAMA BUKU</th>
                                <th width="150" class="text-center">JUMLAH BUKU</th>
                            </tr>
                        </thead>
                        <tbody>
                            ' . (count($dataBuku) > 0
                ? implode('', $dataBuku)
                : '<tr><td colspan="3" class="text-center text-muted">Tidak ada buku.</td></tr>') . '
                        </tbody>
                    </table>
                </div>
            </div>
        ';

            return response()->json([
                'html' => $html
            ]);
        }
    }
    public function cancel()
    {
        if (request()->ajax()) {
            DB::beginTransaction();

            try {
                $id = request()->input('id');

                $peminjaman = Peminjaman::find($id);
                $peminjamandetail = Peminjamandetail::where('no_transaksi', $peminjaman->no_transaksi)->get();

                foreach ($peminjamandetail as $row) {
                    Buku::where('id', $row->buku_id)->update([
                        'jumlah_buku' => DB::raw("jumlah_buku + $row->jumlah_buku"),
                        'buku_dipinjam' => DB::raw("buku_dipinjam - $row->jumlah_buku"),
                    ]);
                }

                $post = Peminjaman::where('id', $id)->update([
                    'status' => 0,
                    'cancel_date' => Carbon::now(),
                    'operator_cancel' => auth()->user()->id
                ]);

                if ($post) {
                    DB::commit();
                    return response()->json([
                        'status' => 200,
                        'message' => 'Peminjaman buku berhasil dibatalkan!',
                        'icon' => 'success',
                    ]);
                }
            } catch (\Exception $e) {
                DB::rollBack();
                return response()->json([
                    'status' => 500,
                    'message' => $e->getMessage(),
                    'icon' => 'error',
                ]);
            }
        }
    }
    public function return()
    {
        if (request()->ajax()) {
            DB::beginTransaction();

            try {
                $id = request()->input('id');
                $denda_edit = request()->input('denda');

                $peminjaman = Peminjaman::find($id);
                $peminjamandetail = Peminjamandetail::where('no_transaksi', $peminjaman->no_transaksi)->get();

                $tanggalSekarang = Carbon::now()->startOfDay();
                $tanggalKembali = Carbon::parse($peminjaman->tanggal_kembali)->startOfDay();

                $terlambat = $tanggalSekarang->greaterThan($tanggalKembali)
                    ? $tanggalKembali->diffInDays($tanggalSekarang)
                    : 0;

                $denda = $terlambat > 0 ? 3000 + (($terlambat - 1) * 1000) : 0;

                foreach ($peminjamandetail as $row) {
                    Buku::where('id', $row->buku_id)->update([
                        'jumlah_buku' => DB::raw("jumlah_buku + $row->jumlah_buku"),
                        'buku_dipinjam' => DB::raw("buku_dipinjam - $row->jumlah_buku"),
                    ]);
                }

                $update = Peminjaman::where('id', $id)->update([
                    'return_date' => Carbon::now(),
                    'operator_return' => auth()->user()->id,
                    'denda_real' => $denda,
                    'denda_edit' => $denda_edit,
                    'status' => 2,
                ]);

                if ($update) {
                    DB::commit();
                    return response()->json([
                        'status' => 200,
                        'message' => 'Peminjaman buku berhasil dikembalikan!',
                        'icon' => 'success',
                    ]);
                }
            } catch (\Exception $e) {
                DB::rollBack();
                return response()->json([
                    'status' => 500,
                    'message' => $e->getMessage(),
                    'icon' => 'error',
                ]);
            }
        }
    }
}
