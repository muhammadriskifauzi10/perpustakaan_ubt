<?php

namespace App\Http\Controllers\Dashboard\Peminjamanbuku;

use App\Http\Controllers\Controller;
use App\Models\Peminjamandetail;
use App\Models\Peminjamman;
use App\Models\Usert;
use Carbon\Carbon;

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
        $peminjamanbuku = Peminjamman::with('detail')
            ->orderBy('created_at', 'DESC')
            ->get();

        $output = [];
        $no = 1;

        foreach ($peminjamanbuku as $row) {
            $aksi = '
            <div class="d-flex align-items-center justify-content-center gap-1">
                <button type="button" class="btn btn-primary btn-sm"
                    onclick="onDetail(\'' . $row->no_transaksi . '\')">
                    <i class="fa fa-eye"></i>
                </button>
            </div>
        ';

            $output[] = [
                'aksi' => $aksi,
                'no_transaksi' => $row->no_transaksi,
                'tanggal_pinjam' => Carbon::parse($row->tanggal_pinjam)->format('d-m-Y H:i'),
                'nama' => "Testing",
                'no_identitas' => $row->no_identitas,
                'judul_buku' => $row->buku->title,
                'jenis' => $row->buku->jenis_buku,
                'pinjam' => $row->detail->count() . ' Buku',
                'tanggal_pinjam' => Carbon::parse($row->tanggal_kembali)->format('d-m-Y H:i'),
                'status' => 1,
            ];
        }

        return response()->json([
            'data' => $output
        ]);
    }
    public function tambah()
    {
        $anggota = Usert::wherein('type', [2, 3, 6])->get();

        $data = [
            'judul' => 'Tambah Peminjaman Buku',
            'anggota' => $anggota
        ];

        return view('contents.dashboard.peminjamanbuku.tambahdata', $data);
    }
}
