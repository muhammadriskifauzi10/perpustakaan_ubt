<?php

namespace App\Http\Controllers\Dashboard\Daftarbuku;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Bukudetail;
use App\Models\kategoribuku;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class EditbukuController extends Controller
{
    public function edit($id)
    {
        $id = decrypt($id);

        if (!Buku::where('id', $id)->exists()) {
            abort(404);
        }

        $buku = Buku::findorfail($id);
        $kategoribuku = kategoribuku::all();
        $data = [
            'judul' => 'Edit Buku',
            'buku' => $buku,
            'kategoribuku' => $kategoribuku
        ];

        return view('contents.dashboard.daftarbuku.edit', $data);
    }
    public function update($id)
    {
        $id = decrypt($id);
        if (!Buku::where('id', $id)->exists()) {
            abort(404);
        }
        $buku = Buku::where('id', $id)->first();
        $isbn = htmlspecialchars(request()->input('isbn', true));
        $kode_buku = htmlspecialchars(request()->input('kode_buku', true));
        $kategori = htmlspecialchars(request()->input('kategori', true));
        $judul = htmlspecialchars(request()->input('judul', true));
        $penulis = htmlspecialchars(request()->input('penulis', true));
        $tahun = htmlspecialchars(request()->input('tahun', true));
        $jumlah = htmlspecialchars(request()->input('jumlah', true));
        $cover = request()->file('cover');

        $bukulama = Buku::findorfail($id);
        if ($bukulama->isbn == $isbn) {
            $ruleisbn = '';
        } else {
            $ruleisbn = 'unique:bukus,isbn';
        }

        if ($jumlah < $bukulama->buku_dipinjam) {
            $rulejumlah = 'min:' . $bukulama->buku_dipinjam;
            $messagerulejumlah = $bukulama->buku_dipinjam;
        } else {
            if ($jumlah < 1) {
                $rulejumlah = 'min:1';
                $messagerulejumlah = 1;
            } else {
                $rulejumlah = '';
                $messagerulejumlah = $bukulama->buku_dipinjam;
            }
        }

        $validator = Validator::make(request()->all(), [
            'isbn' => ['required', $ruleisbn, 'min:10', 'max:13'],
            'kode_buku' => 'required',
            'kategori' => [
                function ($attribute, $value, $fail) {
                    if (!kategoribuku::where('id', (int)$value)->exists()) {
                        $fail('Kategori buku wajib dipilih');
                    }
                },
            ],
            'judul' => 'required',
            'penulis' => 'required',
            'penerbit' => 'required',
            'tahun' => 'required',
            'jumlah' => ['required', 'integer', $rulejumlah],
            'cover' => ['nullable', 'mimes:jpg,jpeg,png', 'max:800']
        ], [
            'isbn.required' => 'ISBN buku wajib diisi',
            'isbn.unique' => 'ISBN buku sudah terdaftar',
            'isbn.min' => 'ISBN buku tidak valid',
            'isbn.max' => 'ISBN buku tidak valid',
            'kode_buku.required' => 'Kode buku wajib diisi',
            'judul.required' => 'Judul buku wajib diisi',
            'penulis.required' => 'Penulis buku wajib diisi',
            'penerbit.required' => 'Penerbit buku wajib diisi',
            'tahun.required' => 'Tahun terbit wajib diisi',
            'jumlah.required' => 'Jumlah buku wajib diisi',
            'jumlah.integer' => 'Jumlah buku wajib diisi',
            'jumlah.min' => 'Jumlah buku minimal ' . $messagerulejumlah,
            'cover.mimes' => 'Ekstensi file hanya mendukung format jpg/jpeg/PNG',
            'cover.max' => 'Maksimal ukuran file hanya 800 KB',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            if ($cover) {
                if ($buku->cover !== 'default.png') {
                    if (file_exists('img/cover/' . $buku->cover)) {
                        unlink('img/cover/' . $buku->cover);
                    }
                }

                $filecover = "cover" . "-" . $buku->id . "." .  $cover->getClientOriginalExtension();
                $file = $cover;
                $tujuan_upload = 'img/cover';
                $file->move($tujuan_upload, $filecover);
            } else {
                $filecover = $buku->cover;
            }

            $update = DB::table('bukus')->where('id', $id)->update([
                'isbn' => $isbn,
                'kode_buku' => $kode_buku,
                'kategoribuku_id' => $kategori,
                'judul' => $judul,
                'penulis' => $penulis,
                'tahun_terbit' => $tahun,
                'jumlah_buku' => $jumlah,
                'cover' => $filecover,
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            if ($update) {
                $buku = DB::table('bukus')->where('id', $id)->first();

                Bukudetail::where('buku_id', $buku->id)->delete();

                
                for ($i = 0; $i < intval($jumlah); $i++) {
                    // generate no inventaris
                    $tahun = date('Y');
                    $infoterakhir = Bukudetail::orderBy('no_inventaris', 'DESC')->first();
    
                    if ($infoterakhir) {
                        $tahunterakhir = Carbon::parse($infoterakhir->created_at)->format('Y');
                        $nomor = (int)substr($infoterakhir->no_inventaris, 0, 6);
                        if ($tahun != $tahunterakhir) {
                            $nomor = 0;
                        }
                    } else {
                        $nomor = 0;
                    }
    
                    $no_inventaris = sprintf('%06d/SCA/%d', $nomor + 1, $tahun);
                    
                    $bukudetail = new Bukudetail();
                    $bukudetail->buku_id = $buku->id;
                    $bukudetail->isbn = $isbn;
                    $bukudetail->no_inventaris = $no_inventaris;
                    $bukudetail->save();
                }

                DB::commit();
                return redirect()->route('daftarbuku')->with('success', 'Buku berhasil diperbarui!');
            } else {
                DB::commit();
                return redirect()->back()->with('warning', 'Buku gagal diperbarui!');
            }
        } catch (Exception $e) {
            DB::rollBack();
            echo $e->getMessage();
        }
    }
}
