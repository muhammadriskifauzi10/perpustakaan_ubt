<?php

namespace App\Http\Controllers\Dashboard\Inventaris;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Bukudetail;
use App\Models\Iteminventaris;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class MainController extends Controller
{
    public function index()
    {
        $data = [
            'judul' => 'Inventaris Buku'
        ];

        return view('contents.dashboard.inventaris.main', $data);
    }
    public function datatabledaftarbuku()
    {
        $buku = request()->input('buku');

        $daftarbuku = Iteminventaris::with([
            'buku',
        ])
            ->when($buku, function ($query) use ($buku) {
                $query->where('buku_id', $buku);
            })
            ->orderBy('id', 'DESC')->get();

        $output = [];
        $no = 1;
        foreach ($daftarbuku as $row) {
            $output[] = [
                'nomor'         => $no++,
                'item_code'     => $row->item_code,
                'tanggal_order' => Carbon::parse($row->order_date)->format('d-m-Y'),
                'tanggal_diterima' => Carbon::parse($row->received_date)->format('d-m-Y'),
                'judul'         => $row->buku->title ? ucwords($row->buku->title) : '',
                'penulis'       => $row->buku->penulisbuku->nama ?? $row->buku->penulisbuku->nama ?? '',
                'penerbit'       => $row->buku->penerbitbuku->nama ?? $row->buku->penerbitbuku->nama ?? '',
                'kategori'       => $row->buku->kategoribuku->nama ?? $row->buku->kategoribuku->nama ?? '',
                'tahun_terbit'  => $row->buku->publish_year ?? '',
            ];
        }
        return response()->json([
            'data' => $output
        ]);
    }
}
