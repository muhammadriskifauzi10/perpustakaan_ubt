<?php

namespace App\Http\Controllers\Dashboard\Inventaris;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Iteminventaris;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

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
            ->where('status', 1)
            ->orderBy('id', 'DESC')->get();

        $output = [];
        foreach ($daftarbuku as $row) {
            $aksi = '
            <div class="d-flex align-items-center justify-content-center gap-1">
                <button type="button" class="btn btn-danger d-flex align-items-center" onclick="hapusItem(' . $row->id . ')" data-bs-toggle="tooltip" title="Hapus Inventaris" style="width: 40px;">
                    <i class="fa fa-trash"></i>
                </button>
            </div>
            ';

            $output[] = [
                'aksi'         => $aksi,
                'id'           => $row->id,
                'item_code'     => $row->item_code,
                'book_code'     => $row->buku->kode_buku ?? '-',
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
    public function cetak()
    {
        $ids = request()->input('ids');

        $daftarInventaris = Iteminventaris::with([
            'buku:id,kode_buku'
        ])
            ->whereIn('id', $ids)
            ->where('status', 1)
            ->orderBy('id', 'ASC')
            ->get();

        foreach ($daftarInventaris as $item) {
            $item->barcode = 'https://bwipjs-api.metafloor.com/?bcid=code128&text='
                . urlencode($item->item_code)
                . '&scale=2&height=10';
        }

        $pdf = Pdf::loadView('contents.dashboard.inventaris.cetak', [
            'daftarInventaris' => $daftarInventaris
        ])
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'isRemoteEnabled' => true
            ]);

        return $pdf->stream('label-inventaris.pdf');
    }
    public function destroy()
    {
        if (request()->ajax()) {
            DB::beginTransaction();

            try {
                $id = request()->input('id');

                $iteminventaris = Iteminventaris::where('id', $id)->first();
                $buku = Buku::where('id', $iteminventaris->buku_id)->first();

                $update = Iteminventaris::where('id', $id)->update([
                    'destroy_date' => Carbon::now(),
                    'operator_destroy' => auth()->user()->id,
                    'status' => 0,
                ]);

                if ($update) {
                    $buku->decrement('jumlah_buku', 1);

                    DB::commit();
                    return response()->json([
                        'status' => 200,
                        'message' => 'Item inventaris berhasil dihapus!',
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
