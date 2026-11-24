<?php

namespace App\Http\Controllers\Dashboard\pengguna;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class PenggunaController extends Controller
{
    public function index()
    {
        $data = [
            'judul' => 'Pengguna',
        ];

        return view('contents.dashboard.pengguna.main', $data);
    }
    public function datatablepengguna()
    {
        $pengguna = User::orderby('role_id', 'ASC')->orderby('created_at', 'ASC')->get();

        $output = [];
        $no = 1;
        foreach ($pengguna as $row) {
            $output[] = [
                'nomor' => '<strong>' . $no++ . '</strong>',
                'role' => $row->roles->role,
                'nama_pengguna' => $row->username,
                'status' => $row->status == 1 ? '<span class="badge bg-green">Aktif</span>' : '<span class="badge bg-red">-</span>',
            ];
        }

        return response()->json([
            'data' => $output
        ]);
    }
}
