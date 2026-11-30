<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class MainController extends Controller
{
    public function index()
    {
        $data = [
            'judul' => 'Dasbor'
        ];

        return view('contents.dashboard.main', $data);
    }
    public function logout()
    {
        Auth::logout();

        // request()->session()->invalidate();

        request()->session()->regenerateToken();

        return redirect('/');
    }
}
