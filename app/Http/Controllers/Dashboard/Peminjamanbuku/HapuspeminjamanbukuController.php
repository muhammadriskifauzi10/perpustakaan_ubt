<?php

namespace App\Http\Controllers\Dashboard\Peminjamanbuku;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjamandetail;
use App\Models\Peminjamman;
use Exception;

class HapuspeminjamanbukuController extends Controller
{
    public function destroy()
    {
        try {
            if (request()->ajax()) {
                $id = htmlspecialchars(request()->input('id', true));

                if (Peminjamandetail::where('id', $id)->exists()) {
                    $detailpeminjamanbuku = Peminjamandetail::where('id', $id)->first();
                    $buku = Buku::where('id', $detailpeminjamanbuku->buku_id)->first();

                    Buku::where('id', $detailpeminjamanbuku->buku_id)->update([
                        'buku_dipinjam' => $buku->buku_dipinjam - 1
                    ]);

                    Peminjamandetail::where('id', $id)->update([
                        'status' => 0
                    ]);

                    return response()->json([
                        'status' => 200,
                        'message' => 'Peminjaman berhasil dibatalkan!'
                    ]);
                } else {
                    return response()->json([
                        'status' => 404,
                        'message' => 'Opps, terjadi kesalahan!'
                    ]);
                }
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
