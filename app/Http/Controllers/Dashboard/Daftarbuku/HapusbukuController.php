<?php

namespace App\Http\Controllers\Dashboard\Daftarbuku;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Exception;

class HapusbukuController extends Controller
{
    public function destroy()
    {
        try {
            if (request()->ajax()) {
                $id = htmlspecialchars(request()->input('id', true));
                $buku = Buku::where('id', $id)->first();

                if (!Buku::where('id', $id)->exists()) {
                    return response()->json([
                        'status' => 404,
                        'message' => 'Opps, terjadi kesalahan!'
                    ]);
                }

                if ($buku->buku_dipinjam > 0) {
                    return response()->json([
                        'status' => 404,
                        'message' => 'Opps, tidak bisa menghapus buku karena buku masih ada dipinjam!'
                    ]);
                }

                Buku::where('id', $id)->update([
                    'status' => 0
                ]);

                return response()->json([
                    'status' => 200,
                    'message' => 'Buku berhasil dihapus!'
                ]);
            } else {
                return response()->json([
                    'status' => 404,
                    'message' => 'Opps, terjadi kesalahan!'
                ]);
            }
        } catch (Exception $e) {
            return response()->json([
                'status' => 404,
                'message' => 'Opps, terjadi kesalahan!'
            ]);
        }
    }
}
