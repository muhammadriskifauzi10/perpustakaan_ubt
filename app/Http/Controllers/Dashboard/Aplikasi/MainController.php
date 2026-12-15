<?php

namespace App\Http\Controllers\Dashboard\Aplikasi;

use App\Http\Controllers\Controller;
use App\Models\Aplikasi;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class MainController extends Controller
{
    public function index()
    {
        $aplikasi = Aplikasi::find(1);

        if (!$aplikasi) {
            abort(404);
        }

        $data = [
            'judul' => 'Aplikasi',
            'aplikasi' => $aplikasi
        ];

        return view('contents.dashboard.aplikasi.main', $data);
    }
    public function update()
    {
        $aplikasi = Aplikasi::findOrFail(1);

        $validator = Validator::make(request()->all(), [
            'jam_operasional' => 'required',
        ], [
            'jam_operasional.required' => 'Jam operasional wajib diisi',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $aplikasi->update([
                'jam_operasional' => request()->input('jam_operasional'),
            ]);

            DB::commit();

            return redirect()
                ->back()
                ->with('success', 'Jam operasional berhasil diperbarui!');
        } catch (Exception $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->with('error', 'Jam operasional gagal diperbarui!');
        }
    }
}
