<?php

namespace App\Http\Controllers\Dashboard\Pengunjung;

use App\Http\Controllers\Controller;
use App\Models\Pengunjung;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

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
        $tanggal = request()->input('tanggal');

        $peminjamanbuku = Pengunjung::when($tanggal, function ($query) use ($tanggal) {
            $query->whereDate('tanggal_berkunjung', $tanggal);
        })
            ->orderBy('tanggal_berkunjung', 'DESC')
            ->get();

        $output = [];
        $no = 1;
        foreach ($peminjamanbuku as $row) {
            $output[] = [
                'nomor' => $no++,
                'tanggal_berkunjung' => Carbon::parse($row->tanggal_berkunjung)->format('d-m-Y H:i'),
                'identifier' => $row->identifier,
                'name' => $row->name,
                'type' => $row->type_name
            ];
        }

        return response()->json([
            'data' => $output
        ]);
    }
    public function scan()
    {
        if (request()->ajax()) {
            try {
                DB::beginTransaction();

                $identifier = request()->input('identifier');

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
                    ->where('identifier', $identifier)
                    ->values();

                // validasi
                if (count($datauser) < 1) {
                    return response()->json([
                        'status' => 400,
                        'message' => 'Maaf, NIDN/NIM Anda tidak terdaftar!',
                        'icon' => 'info',
                    ]);
                }

                $now = Carbon::now();
                $jadwal = '';
                // Tentukan jadwal
                if ($now->between(
                    Carbon::today()->setTime(3, 31),
                    Carbon::today()->setTime(11, 0)
                )) {
                    $jadwal = 'pagi';
                } elseif ($now->between(
                    Carbon::today()->setTime(11, 1),
                    Carbon::today()->setTime(17, 59)
                )) {
                    $jadwal = 'siang';
                } elseif ($now->between(
                    Carbon::today()->setTime(18, 0),
                    Carbon::today()->setTime(23, 59)
                )) {
                    $jadwal = 'malam';
                } elseif ($now->between(
                    Carbon::today()->setTime(0, 0),
                    Carbon::today()->setTime(3, 0)
                )) {
                    $jadwal = 'tengah malam';
                }

                // Simpan data scan
                Pengunjung::create([
                    'tanggal_berkunjung' => $now->format('Y-m-d H:i:s'),
                    'waktu_berkunjung' => $jadwal,
                    'identifier' => $datauser[0]['identifier'],
                    'name' => $datauser[0]['name'],
                    'email' => $datauser[0]['email'],
                    'unit_id' => $datauser[0]['unit_id'],
                    'type' => $datauser[0]['type']
                ]);

                DB::commit();
                return response()->json([
                    'status' => 201,
                    'message' => "<p>SELAMAT BERKUNJUNG <h3>" . $datauser[0]['name'] . '</h3></p>',
                    'icon' => 'success',
                ]);
            } catch (Exception $e) {
                DB::rollBack();
                return response()->json([
                    'status' => 500,
                    'message' => 'Terjadi kesalahan pada server: ' . $e->getMessage(),
                    'icon' => 'error',
                ]);
            }
        }
    }
}
