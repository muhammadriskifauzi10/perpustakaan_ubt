<?php

namespace App\Http\Controllers\Dashboard\Inventaris\Daftarbuku;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Bukudetail;
use Barryvdh\DomPDF\Facade\Pdf;

class MainController extends Controller
{
    public function index()
    {
        $data = [
            'judul' => 'Daftar Buku Inventaris'
        ];

        return view('contents.dashboard.inventaris.daftarbuku.main', $data);
    }
    public function datatabledaftarbuku()
    {
        $daftarbukuinventaris = Bukudetail::join('bukus', 'bukudetails.buku_id', '=', 'bukus.id')
            ->select(
                'bukudetails.id',
                'bukus.isbn',
                'bukudetails.no_inventaris',
                'bukus.kode_buku',
                'bukus.kategoribuku_id',
                'bukus.judul',
                'bukus.penulis',
                'bukus.penerbit',
                'bukus.tahun_terbit',
            )
            ->where('bukus.status', 1)
            ->orderBy('id', 'ASC')->get();

        $output = [];
        $no = 1;
        foreach ($daftarbukuinventaris as $row) {
            $output[] = [
                'no' => $no++,
                'no_inventaris' => $row->no_inventaris ? ucwords($row->no_inventaris) : '-',
                'isbn' => $row->isbn ? ucwords($row->isbn) : '-',
                'kode_buku' => ucwords($row->kode_buku),
                'judul' => ucwords($row->judul),
                'kategori' => ucwords($row->kategoribukus->nama),
                'penulis' => $row->penulis,
                'tahun_terbit' => $row->tahun_terbit,
            ];
        }
        return response()->json([
            'data' => $output
        ]);
    }
    public function getmodalcetaklabel()
    {
        if (request()->ajax()) {
            $optionlabel = [];

            $daftarbukuinventaris = Bukudetail::join('bukus', 'bukudetails.buku_id', '=', 'bukus.id')
                ->select(
                    'bukudetails.id',
                    'bukus.isbn',
                    'bukudetails.no_inventaris',
                    'bukus.kode_buku',
                    'bukus.kategoribuku_id',
                    'bukus.judul',
                    'bukus.penulis',
                    'bukus.penerbit',
                    'bukus.tahun_terbit',
                    'bukus.jumlah_buku',
                    'bukus.buku_dipinjam',
                )
                ->whereNotNull('bukudetails.isbn')
                ->whereNotNull('bukus.kode_buku')
                ->orderBy('id', 'ASC')->get();

            foreach ($daftarbukuinventaris as $row) {
                $optionlabel[] = ' <option value="' . $row->id . '">' . $row->no_inventaris . ' - ' . $row->judul . '</option>';
            }

            $dataHTML = '
                <form class="modal-content" action="' . route('inventaris.daftarbuku.cetaklabel') . '" autocomplete="off" target="__blank">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="universalModalLabel">Cetak Label</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="judul" class="form-label fw-bold">Pilih Judul Buku</label>
                            <select class="form-select form-select-2"
                                name="judul[]" id="judul" multiple="multiple" style="width: 100%;">
                                <option>Pilih Judul Buku</option>
                                ' . implode(" ", $optionlabel) . '
                            </select>
                        </div>
                        <div>
                            <label for="jenislabel" class="form-label fw-bold">Pilih Jenis Label</label>
                            <select class="form-select form-select-2"
                                name="jenislabel" id="jenislabel" style="width: 100%;">
                                <option>Pilih Jenis Label</option>
                                <option value="barcode">Label Bercode</option>
                                <option value="punggung">Label Punggung</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary w-100" id="btnRequest">
                            <i class="fa fa-barcode me-1"></i>
                            Print
                        </button>
                    </div>
                </form>
                ';

            $response = [
                'status' => 200,
                'message' => 'Form Modal',
                'dataHTML' => $dataHTML
            ];
        } else {
            $response = [
                'status' => 400,
                'message' => 'Opps, terjadi kesalahan',
            ];
        }

        return response()->json($response);
    }
    public function cetaklabel()
    {
        $judul = request()->input('judul');
        $jenislabel = request()->input('jenislabel');

        if (!$judul || $jenislabel == "Pilih Jenis Label") {
            return redirect()->route('inventaris.daftarbuku')->with('failed', 'Kolom wajib diisi');
        }

        $daftarbukuinventaris = Bukudetail::join('bukus', 'bukudetails.buku_id', '=', 'bukus.id')
            ->select(
                'bukudetails.id',
                'bukus.isbn',
                'bukudetails.no_inventaris',
                'bukus.kode_buku',
                'bukus.kategoribuku_id',
                'bukus.judul',
                'bukus.penulis',
                'bukus.penerbit',
                'bukus.tahun_terbit',
            )->whereIn('bukudetails.id', $judul)->get();

        $data = [
            'judul' => 'Cetak Label',
            'daftarbukuinventaris' => $daftarbukuinventaris,
        ];

        if ($jenislabel == "barcode") {
            $width = 80 * 2.83465; // 80 mm to points
            $height = 25 * 2.83465; // 30 mm to points

            // Generate PDF
            $pdf = Pdf::loadView('contents.dashboard.inventaris.daftarbuku.cetak.pdf.labelbarcode', $data)
                ->setPaper([0, 0, $width, $height]);

            return $pdf->stream('labelbercode.pdf');
        } else {
            // Generate PDF
            $pdf = Pdf::loadView('contents.dashboard.inventaris.daftarbuku.cetak.pdf.labelpunggung', $data);

            return $pdf->stream('labelpunggung.pdf');
        }
    }
}
