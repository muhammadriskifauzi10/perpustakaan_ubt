<?php

namespace App\Http\Controllers\Dashboard\Role;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {
        $data = [
            'judul' => 'Role',
        ];

        return view('contents.dashboard.role.main', $data);
    }
    public function datatablerole()
    {
        $role = Role::orderby('created_at', 'ASC')->get();

        $output = [];
        $no = 1;
        foreach ($role as $row) {
            $output[] = [
                'nomor' => '<strong>' . $no++ . '</strong>',
                'nama_role' => $row->role,
            ];
        }

        return response()->json([
            'data' => $output
        ]);
    }
}
