<?php

namespace App\Http\Controllers\Dashboard\Pengunjung;

use App\Http\Controllers\Controller;
use App\Models\Pengunjung;
use Carbon\Carbon;
use Illuminate\Http\Request;

class MainController extends Controller
{
    public function index()
    {
        $data = [
            'judul' => 'Daftar Pengunjung'
        ];

        return view('contents.dashboard.pengunjung.main', $data);
    }
    public function datatablepengunjung()
    {
        $minDate = request()->input('min');
        $maxDate = request()->input('max');
        $jenis_pengunjung = request()->input('jenis_pengunjung');

        $pengunjung = Pengunjung::when($minDate && $maxDate, function ($query) use ($minDate, $maxDate) {
            $query->whereDate('tanggal_pengunjung', '>=', $minDate)
                ->whereDate('tanggal_pengunjung', '<=', $maxDate);
        })
            ->when($jenis_pengunjung, function ($query) use ($jenis_pengunjung) {
                if ($jenis_pengunjung == "Dosen") {
                    return $query->where('jenis_pengunjung', $jenis_pengunjung);
                } elseif ($jenis_pengunjung == "Mahasiswa") {
                    return $query->where('jenis_pengunjung', $jenis_pengunjung);
                }
            })
            ->orderBy('tanggal_pengunjung', 'DESC')->get();

        $output = [];
        $no = 1;
        foreach ($pengunjung as $row) {
            $output[] = [
                'no' => $no++,
                'tanggal_pengunjung' => Carbon::parse($row->tanggal_pengunjung)->format('Y-m-d H:i:s'),
                'jenis_pengunjung' => $row->jenis_pengunjung,
                'nama_pengunjung' => $row->nama_pengunjung,
                'no_identitas' => $row->no_identitas
            ];
        }
        return response()->json([
            'data' => $output,
            'tot_dosen' => Pengunjung::when($minDate && $maxDate, function ($query) use ($minDate, $maxDate) {
                $query->whereDate('tanggal_pengunjung', '>=', $minDate)
                    ->whereDate('tanggal_pengunjung', '<=', $maxDate);
            })
                ->where('jenis_pengunjung', 'Dosen')
                ->get()->count(),
            'tot_mahasiswa' => Pengunjung::when($minDate && $maxDate, function ($query) use ($minDate, $maxDate) {
                $query->whereDate('tanggal_pengunjung', '>=', $minDate)
                    ->whereDate('tanggal_pengunjung', '<=', $maxDate);
            })
                ->where('jenis_pengunjung', 'Mahasiswa')
                ->get()->count()
        ]);
    }
}
