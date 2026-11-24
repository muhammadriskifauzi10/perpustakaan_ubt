<?php

namespace App\Http\Controllers\Dashboard\Peminjamanbuku;

use App\Http\Controllers\Controller;
use App\Models\Peminjamandetail;
use App\Models\Peminjamman;
use Carbon\Carbon;

class MainController extends Controller
{
    public function index()
    {
        $data = [
            'judul' => 'Peminjaman Buku'
        ];

        return view('contents.dashboard.peminjamanbuku.main', $data);
    }
    public function datatablepeminjamanbuku()
    {
        $peminjamanbuku = Peminjamman::orderBy('created_at', 'DESC')->get();

        $output = [];
        $no = 1;
        foreach ($peminjamanbuku as $row) {
            $aksi = '
            <div class="d-flex align-items-center justify-content-center gap-1">
                <a href="' . route('peminjamanbuku.detail', encrypt($row->id)) . '" class="btn btn-warning d-flex align-items-center">
                    <i class="fa fa-eye"></i>
                </a>
            </div>
            ';

            $output[] = [
                'no' => $no++,
                'jenis_anggota' => $row->jenis_anggota,
                'nama_peminjam' => $row->nama_peminjam,
                'no_identitas' => $row->no_identitas,
                'pinjam' => Peminjamandetail::where('no_identitas', $row->no_identitas)->where('status', 1)->get()->count() . " Buku",
                'aksi' => $aksi,
            ];
        }
        return response()->json([
            'data' => $output
        ]);
    }
}
