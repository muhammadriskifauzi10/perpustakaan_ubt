<?php

namespace App\Http\Controllers\Dashboard\Daftarbuku;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Barryvdh\DomPDF\Facade\Pdf;

class MainController extends Controller
{
    public function index()
    {
        $data = [
            'judul' => 'Daftar Buku'
        ];

        return view('contents.dashboard.daftarbuku.main', $data);
    }
    public function datatabledaftarbuku()
    {
        $daftarbuku = Buku::orderBy('id', 'ASC')->where('status', 1)->get();

        $output = [];
        $no = 1;
        foreach ($daftarbuku as $row) {
            $aksi = '
            <div class="d-flex align-items-center justify-content-center gap-1">
                <a href="' . route('daftarbuku.edit', encrypt($row->id)) . '" class="btn btn-warning d-flex align-items-center">
                    <i class="fa fa-edit"></i>
                </a>
                <button type="button" class="btn btn-danger d-flex align-items-center" onclick="hapusbuku(' . $row->id . ')">
                    <i class="fa fa-trash"></i>
                </button>
            </div>
            ';
            $output[] = [
                'no' => $no++,
                'isbn' => $row->isbn ? ucwords($row->isbn) : '-',
                'kode_buku' => nl2br(ucwords($row->kode_buku)),
                'judul' => ucwords($row->judul),
                'kategori' => ucwords($row->kategoribukus->nama),
                'penulis' => $row->penulis,
                'tahun_terbit' => $row->tahun_terbit,
                'jumlah_buku' => $row->jumlah_buku,
                'buku_dipinjam' => $row->buku_dipinjam,
                'aksi' => $aksi,
            ];
        }
        return response()->json([
            'data' => $output
        ]);
    }
}
