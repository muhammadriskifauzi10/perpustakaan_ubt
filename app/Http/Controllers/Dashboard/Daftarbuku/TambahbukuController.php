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

class TambahbukuController extends Controller
{
    public function index()
    {
        $kategoribuku = kategoribuku::all();
        $data = [
            'judul' => 'tambah Buku',
            'kategoribuku' => $kategoribuku
        ];

        return view('contents.dashboard.daftarbuku.tambahdata', $data);
    }
    public function create()
    {
        $isbn = htmlspecialchars(request()->input('isbn', true));
        $kode_buku = htmlspecialchars(request()->input('kode_buku', true));
        $kategori = htmlspecialchars(request()->input('kategori', true));
        $judul = htmlspecialchars(request()->input('judul', true));
        $penulis = htmlspecialchars(request()->input('penulis', true));
        $penerbit = htmlspecialchars(request()->input('penerbit', true));
        $tahun = htmlspecialchars(request()->input('tahun', true));
        $jumlah = htmlspecialchars(request()->input('jumlah', true));
        $cover = request()->file('cover');

        $validator = Validator::make(request()->all(), [
            'isbn' => 'required|unique:bukus,isbn|min:10|max:13',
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
            'jumlah' => 'required|integer|min:1',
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
            'jumlah.min' => 'Jumlah buku wajib diisi',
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

            $buku = new Buku();
            $buku->isbn = $isbn;
            $buku->kode_buku = $kode_buku;
            $buku->kategoribuku_id = $kategori;
            $buku->judul = $judul;
            $buku->penulis = $penulis;
            $buku->penerbit = $penerbit;
            $buku->tahun_terbit = $tahun;
            $buku->jumlah_buku = $jumlah;
            $post = $buku->save();

            if ($post) {
                if ($cover) {
                    $filecover = "cover" . "-" . $buku->id . "." .  $cover->getClientOriginalExtension();
                    $file = $cover;
                    $tujuan_upload = 'img/cover';
                    $file->move($tujuan_upload, $filecover);
                } else {
                    $filecover = 'default.png';
                }

                Buku::where('id', $buku->id)->update([
                    'cover' => $filecover
                ]);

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

                for ($i = 0; $i < intval($jumlah); $i++) {
                    $bukudetail = new Bukudetail();
                    $bukudetail->buku_id = $buku->id;
                    $bukudetail->isbn = $isbn;
                    $bukudetail->no_inventaris = $no_inventaris;
                    $bukudetail->save();
                }

                DB::commit();
                return redirect()->route('daftarbuku')->with('success', 'Buku berhasil ditambahkan!');
            }
        } catch (Exception $e) {
            DB::rollBack();
            echo $e->getMessage();
        }
    }
    public function tambahkategoribuku()
    {
        try {
            if (request()->ajax()) {
                $kategori = htmlspecialchars(request()->input('kategori', true));

                $validator = Validator::make(request()->all(), [
                    'kategori' => 'required|unique:kategoribukus,nama',
                ], [
                    'kategori.required' => 'Kategori buku wajib diisi',
                    'kategori.unique' => 'Kategori buku sudah terdaftar',
                ]);

                if ($validator->fails()) {
                    return response()->json([
                        'status' => 422,
                        'error' => $validator->errors()
                    ]);
                }

                $kategoribuku = new kategoribuku();
                $kategoribuku->nama = $kategori;
                $kategoribuku->save();

                return response()->json([
                    'status' => 201,
                    'message' => 'Kategori buku berhasil ditambahkan!'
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
