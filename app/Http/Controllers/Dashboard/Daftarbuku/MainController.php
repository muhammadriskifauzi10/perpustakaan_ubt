<?php

namespace App\Http\Controllers\Dashboard\Daftarbuku;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Iteminventaris;
use App\Models\Kategoribuku;
use App\Models\Penerbit;
use App\Models\Penulis;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class MainController extends Controller
{
    public function index()
    {
        $data = [
            'judul' => 'Daftar Buku'
        ];

        return view('contents.dashboard.daftarbuku.main', $data);
    }
    public function datatabledaftarbuku()
    {
        $jenis_buku = request()->input('jenis_buku');
        $kategori = request()->input('kategori');
        $penulis = request()->input('penulis');
        $penerbit = request()->input('penerbit');

        $daftarbuku = Buku::with([
            'kategoribuku',
            'penulisbuku',
            'penerbitbuku'
        ])
            ->when($jenis_buku, function ($query) use ($jenis_buku) {
                $query->where('jenis_buku', $jenis_buku);
            })
            ->when($kategori, function ($query) use ($kategori) {
                $query->where('kategoribuku_id', $kategori);
            })
            ->when($penulis, function ($query) use ($penulis) {
                $query->where('author_id', $penulis);
            })
            ->when($penerbit, function ($query) use ($penerbit) {
                $query->where('publisher_id', $penerbit);
            })
            ->orderBy('id', 'DESC')->where('status', 1)->get();

        $output = [];
        $no = 1;
        foreach ($daftarbuku as $row) {
            $aksi = '
            <div class="d-flex align-items-center justify-content-center gap-1">
                <a href="' . route('daftarbuku.edit', encrypt($row->id)) . '" class="btn btn-warning fw-bold d-flex align-items-center justify-content-center" data-bs-toggle="tooltip" title="Edit Daftar Buku" style="width: 40px;">
                    <i class="fa fa-edit"></i>
                </a>
            </div>
            ';
            // <button type="button" class="btn btn-danger d-flex align-items-center" onclick="hapusbuku(' . $row->id . ')">
            //     <i class="fa fa-trash"></i>
            // </button>
            $output[] = [
                'aksi'          => $aksi,
                'judul'         => $row->title ? ucwords($row->title) : '',
                'jenis_buku'      => $row->jenis_buku ?? '',
                'penulis'       => $row->penulisbuku->nama ?? $row->penulisbuku->nama ?? '',
                'penerbit'      => $row->penerbitbuku->nama ?? '',
                'kategori'      => $row->kategoribuku->nama ?? '',
                'tahun_terbit'  => $row->publish_year ?? '',
                'jumlah_buku'   => $row->jumlah_buku ?? 0,
                'buku_dipinjam' => $row->buku_dipinjam ?? 0,
            ];
        }
        return response()->json([
            'data' => $output
        ]);
    }
    public function tambah()
    {
        $kategoribuku = kategoribuku::all();
        $penulis = Penulis::all();
        $penerbit = Penerbit::all();

        $data = [
            'judul' => 'Tambah Buku',
            'kategoribuku' => $kategoribuku,
            'penulis' => $penulis,
            'penerbit' => $penerbit
        ];

        return view('contents.dashboard.daftarbuku.tambah', $data);
    }
    public function create()
    {
        $isbn      = request()->input('isbn');
        $kode_buku = request()->input('kode_buku');
        $kategori  = request()->input('kategori');
        $judul     = request()->input('judul');
        $jenis_buku = request()->input('jenis_buku');
        $penulis   = request()->input('penulis');
        $penerbit  = request()->input('penerbit');
        $tahun     = request()->input('tahun');
        $cover     = request()->file('cover');

        $validator = Validator::make(request()->all(), [
            'isbn' => 'required|unique:buku,isbn_issn',
            'kode_buku' => 'required',
            'judul'    => 'required',
            'kategori' => [
                'required',
                function ($attribute, $value, $fail) {
                    if (!Kategoribuku::where('id', (int) $value)->exists()) {
                        $fail('Kategori buku wajib dipilih');
                    }
                },
            ],
            'penulis' => [
                'required',
                function ($attribute, $value, $fail) {
                    if (!Penulis::where('id', (int) $value)->exists()) {
                        $fail('Penulis buku wajib dipilih');
                    }
                },
            ],
            'penerbit' => [
                'required',
                function ($attribute, $value, $fail) {
                    if (!Penerbit::where('id', (int) $value)->exists()) {
                        $fail('Penerbit buku wajib dipilih');
                    }
                },
            ],
            'tahun'    => 'required|digits:4',
            'cover' => [
                'nullable',
                'mimes:jpg,jpeg,png',
                'max:800',
            ],
        ], [
            'isbn.required' => 'ISBN buku wajib diisi',
            'isbn.unique'   => 'ISBN buku sudah terdaftar',
            'isbn.min'      => 'ISBN buku tidak valid',
            'isbn.max'      => 'ISBN buku tidak valid',

            'kode_buku.required' => 'Kode buku wajib diisi',

            'judul.required'    => 'Judul buku wajib diisi',

            'kategori.required' => 'Kategori buku wajib dipilih',

            'penulis.required'  => 'Penulis buku wajib diisi',

            'penerbit.required' => 'Penerbit buku wajib diisi',

            'tahun.required'    => 'Tahun terbit wajib diisi',
            'tahun.digits'      => 'Tahun terbit harus terdiri dari 4 angka',

            'cover.mimes' => 'Ekstensi file hanya mendukung format JPG/JPEG/PNG',
            'cover.max'   => 'Maksimal ukuran file hanya 800 KB',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            // simpan
            $post = Buku::create([
                'isbn_issn'       => $isbn,
                'kode_buku'     => $kode_buku,
                'title'           => $judul,
                'jenis_buku'           => $jenis_buku,
                'kategoribuku_id' => $kategori,
                'author_id' => $penulis,
                'publisher_id' => $penerbit,
                'publish_year'    => $tahun,
                'operator_id'    => auth()->user()->id,
            ]);

            if ($post) {
                if ($cover) {
                    $time = time();
                    $basePath = $_SERVER['DOCUMENT_ROOT'] . "/img";

                    // Foto KTP
                    $fotocoverName = null;
                    if (request()->hasFile('cover')) {
                        $path = "$basePath/cover/";

                        if (!file_exists($path)) {
                            mkdir($path, 0777, true);
                        }

                        $fotocoverName = $time . '.' . $cover->getClientOriginalExtension();

                        $cover->move($path, $fotocoverName);
                    }
                } else {
                    $fotocoverName = 'default.png';
                }

                Buku::where('id', $post->id)->update([
                    'image' => $fotocoverName
                ]);


                DB::commit();
                return redirect()->back()->with('success', 'Buku berhasil ditambahkan!');
            }
        } catch (Exception $e) {
            DB::rollBack();
            echo $e->getMessage();
        }
    }
    public function createkategoribuku()
    {
        $kategori = request()->input('kategoribuku');

        $validator = Validator::make(request()->all(), [
            'kategoribuku' => 'required|unique:kategoribuku,nama',
        ], [
            'kategoribuku.required' => 'Kategori buku wajib diisi',
            'kategoribuku.unique'   => 'Kategori buku sudah terdaftar',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput()
                ->with('active_tab', 'kategori-pane');
        }

        try {
            DB::beginTransaction();

            Kategoribuku::create([
                'nama' => $kategori,
            ]);



            DB::commit();
            return redirect()
                ->back()
                ->with('success', 'Kategori buku berhasil ditambahkan!')
                ->with('active_tab', 'kategori-pane');
        } catch (Exception $e) {
            DB::rollBack();
            echo $e->getMessage();
        }
    }
    public function createpenulisbuku()
    {
        $penulis = request()->input('penulisbuku');

        $validator = Validator::make(request()->all(), [
            'penulisbuku' => 'required|unique:author,nama',
        ], [
            'penulisbuku.required' => 'Penulis buku wajib diisi',
            'penulisbuku.unique'   => 'Penulis buku sudah terdaftar',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput()
                ->with('active_tab', 'penulis-pane');
        }

        try {
            DB::beginTransaction();

            Penulis::create([
                'nama' => $penulis,
            ]);

            DB::commit();
            return redirect()
                ->back()
                ->with('success', 'Penulis buku berhasil ditambahkan!')
                ->with('active_tab', 'penulis-pane');
        } catch (Exception $e) {
            DB::rollBack();
            echo $e->getMessage();
        }
    }
    public function createpenerbitbuku()
    {
        $penerbit = request()->input('penerbitbuku');

        $validator = Validator::make(request()->all(), [
            'penerbitbuku' => 'required|unique:publisher,nama',
        ], [
            'penerbitbuku.required' => 'Penerbit buku wajib diisi',
            'penerbitbuku.unique'   => 'Penerbit buku sudah terdaftar',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput()
                ->with('active_tab', 'penerbit-pane');
        }

        try {
            DB::beginTransaction();

            Penerbit::create([
                'nama' => $penerbit,
            ]);

            DB::commit();
            return redirect()
                ->back()
                ->with('success', 'Penerbit buku berhasil ditambahkan!')
                ->with('active_tab', 'penulis-pane');
        } catch (Exception $e) {
            DB::rollBack();
            echo $e->getMessage();
        }
    }
    public function createorderbuku()
    {
        $tanggal_order = request()->input('tanggal_order');
        $tanggal_diterima = request()->input('tanggal_diterima');
        $buku = request()->input('buku');
        $jumlah_buku = request()->input('jumlah_buku');

        $validator = Validator::make(request()->all(), [
            'tanggal_order'    => 'required|date',
            'tanggal_diterima' => 'required|date|after_or_equal:tanggal_order',
            'buku'             => 'required|exists:buku,id',
            'jumlah_buku'      => 'required|integer|min:1',
        ], [
            'tanggal_order.required'    => 'Tanggal order wajib diisi',
            'tanggal_order.date'        => 'Format tanggal order tidak valid',

            'tanggal_diterima.required'         => 'Tanggal diterima wajib diisi',
            'tanggal_diterima.date'             => 'Format tanggal diterima tidak valid',
            'tanggal_diterima.after_or_equal'   => 'Tanggal diterima tidak boleh sebelum tanggal order',

            'buku.required' => 'Buku wajib dipilih',
            'buku.exists'   => 'Buku yang dipilih tidak ditemukan',

            'jumlah_buku.required' => 'Jumlah buku wajib diisi',
            'jumlah_buku.integer'  => 'Jumlah buku harus berupa angka bulat',
            'jumlah_buku.min'      => 'Jumlah buku minimal 1',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput()
                ->with('active_tab', 'order-pane');
        }

        try {
            DB::beginTransaction();

            // Ambil data buku
            $buku = Buku::where('id', $buku)
                ->lockForUpdate()
                ->firstOrFail();

            // Tentukan jenis kode inventaris
            $isNovel = $buku->jenis_buku == 'Novel';

            if ($isNovel) {
                $lastItem = ItemInventaris::where('item_code', 'LIKE', 'SCA%NOV')
                    ->orderByRaw('CAST(SUBSTRING(item_code, 4, 5) AS UNSIGNED) DESC')
                    ->lockForUpdate()
                    ->first();
            } else {
                $lastItem = ItemInventaris::whereRaw("item_code REGEXP '^SCA[0-9]{5}$'")
                    ->orderByRaw('CAST(SUBSTRING(item_code, 4, 5) AS UNSIGNED) DESC')
                    ->lockForUpdate()
                    ->first();
            }

            // Tentukan nomor urut awal
            $nomor_urut = $lastItem
                ? (int) substr($lastItem->item_code, 3, 5)
                : 0;

            // Generate item inventaris
            for ($i = 0; $i < $jumlah_buku; $i++) {

                $nomor_urut++;

                // Generate item code
                $item_code = 'SCA' . str_pad($nomor_urut, 5, '0', STR_PAD_LEFT);

                if ($isNovel) {
                    $item_code .= 'NOV';
                }

                ItemInventaris::create([
                    'buku_id'      => $buku->id,
                    'item_code'    => $item_code,
                    'received_date' => $tanggal_diterima,
                    'order_date'    => $tanggal_order,
                    'operator_id'    => auth()->user()->id,
                ]);
            }

            $buku->increment('jumlah_buku_real', $jumlah_buku);
            $buku->increment('jumlah_buku', $jumlah_buku);

            DB::commit();
            return redirect()
                ->back()
                ->with('success', 'Penerbit buku berhasil ditambahkan!')
                ->with('active_tab', 'penulis-pane');
        } catch (Exception $e) {
            DB::rollBack();
            echo $e->getMessage();
        }
    }
    public function edit($id)
    {
        $id = decrypt($id);

        if (!Buku::where('id', $id)->exists()) {
            abort(404);
        }

        $buku = Buku::findorfail($id);
        $kategoribuku = Kategoribuku::all();
        $penulis = Penulis::all();
        $penerbit = Penerbit::all();


        $data = [
            'judul' => 'Edit Buku',
            'buku' => $buku,
            'kategoribuku' => $kategoribuku,
            'penulis' => $penulis,
            'penerbit' => $penerbit
        ];

        return view('contents.dashboard.daftarbuku.edit', $data);
    }
    public function update($id)
    {
        $id = decrypt($id);
        if (!Buku::where('id', $id)->exists()) {
            abort(404);
        }

        $daftarbuku = Buku::where('id', $id)->first();

        $isbn      = request()->input('isbn');
        $kode_buku = request()->input('kode_buku');
        $kategori  = request()->input('kategori');
        $judul     = request()->input('judul');
        $jenis_buku = request()->input('jenis_buku');
        $penulis   = request()->input('penulis');
        $penerbit  = request()->input('penerbit');
        $tahun     = request()->input('tahun');
        $cover     = request()->file('cover');

        $bukulama = Buku::findorfail($id);
        if ($bukulama->isbn_issn == $isbn) {
            $ruleisbn = '';
        } else {
            $ruleisbn = 'unique:buku,isbn_issn';
        }


        $validator = Validator::make(request()->all(), [
            'isbn' => ['required', $ruleisbn],
            'kode_buku' => 'required',
            'judul'    => 'required',
            'kategori' => [
                'required',
                function ($attribute, $value, $fail) {
                    if (!Kategoribuku::where('id', (int) $value)->exists()) {
                        $fail('Kategori buku wajib dipilih');
                    }
                },
            ],
            'penulis' => [
                'required',
                function ($attribute, $value, $fail) {
                    if (!Penulis::where('id', (int) $value)->exists()) {
                        $fail('Penulis buku wajib dipilih');
                    }
                },
            ],
            'penerbit' => [
                'required',
                function ($attribute, $value, $fail) {
                    if (!Penerbit::where('id', (int) $value)->exists()) {
                        $fail('Penerbit buku wajib dipilih');
                    }
                },
            ],
            'tahun'    => 'required|digits:4',
            'cover' => [
                'nullable',
                'mimes:jpg,jpeg,png',
                'max:800',
            ],
        ], [
            'isbn.required' => 'ISBN buku wajib diisi',
            'isbn.unique'   => 'ISBN buku sudah terdaftar',
            'isbn.min'      => 'ISBN buku tidak valid',
            'isbn.max'      => 'ISBN buku tidak valid',

            'kode_buku.required' => 'Kode buku wajib diisi',

            'judul.required'    => 'Judul buku wajib diisi',

            'kategori.required' => 'Kategori buku wajib dipilih',

            'penulis.required'  => 'Penulis buku wajib diisi',

            'penerbit.required' => 'Penerbit buku wajib diisi',

            'tahun.required'    => 'Tahun terbit wajib diisi',
            'tahun.digits'      => 'Tahun terbit harus terdiri dari 4 angka',

            'cover.mimes' => 'Ekstensi file hanya mendukung format JPG/JPEG/PNG',
            'cover.max'   => 'Maksimal ukuran file hanya 800 KB',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            // simpan
            $post = Buku::where('id', $daftarbuku->id)->update([
                'isbn_issn'       => $isbn,
                'kode_buku'     => $kode_buku,
                'title'           => $judul,
                'jenis_buku'           => $jenis_buku,
                'kategoribuku_id' => $kategori,
                'author_id' => $penulis,
                'publisher_id' => $penerbit,
                'publish_year'    => $tahun,
            ]);

            if ($post) {
                if ($cover) {
                    $time = time();
                    $basePath = $_SERVER['DOCUMENT_ROOT'] . "/img";

                    // Foto KTP
                    $fotocoverName = null;
                    if (request()->hasFile('cover')) {
                        $path = "$basePath/cover/";

                        if (!file_exists($path)) {
                            mkdir($path, 0777, true);
                        }

                        // Hapus gambar lama jika ada
                        if ($daftarbuku->image && file_exists($path . $daftarbuku->image)) {
                            unlink($path . $daftarbuku->image);
                        }

                        $fotocoverName = $time . '.' . $cover->getClientOriginalExtension();

                        $cover->move($path, $fotocoverName);
                    }
                } else {
                    $fotocoverName = $daftarbuku->image;
                }

                Buku::where('id', $daftarbuku->id)->update([
                    'image' => $fotocoverName
                ]);


                DB::commit();
                return redirect()->back()->with('success', 'Buku berhasil diperbarui!');
            }
        } catch (Exception $e) {
            DB::rollBack();
            echo $e->getMessage();
        }
    }
    // public function destroy()
    // {
    //     if (request()->ajax()) {
    //         try {
    //             DB::beginTransaction();
    //             $id = htmlspecialchars(request()->input('id', true));
    //             $buku = Buku::where('id', $id)->first();

    //             if (!Buku::where('id', $id)->exists()) {
    //                 return response()->json([
    //                     'status' => 404,
    //                     'message' => 'Opps, terjadi kesalahan!'
    //                 ]);
    //             }

    //             if ($buku->buku_dipinjam > 0) {
    //                 return response()->json([
    //                     'status' => 404,
    //                     'message' => 'Opps, tidak bisa menghapus buku karena buku masih ada dipinjam!'
    //                 ]);
    //             }

    //             Buku::where('id', $id)->update([
    //                 'status' => 0
    //             ]);

    //             DB::commit();
    //             return response()->json([
    //                 'status' => 200,
    //                 'message' => 'Buku berhasil dihapus!'
    //             ]);
    //         } catch (Exception $e) {
    //             DB::rollBack();
    //             return response()->json([
    //                 'status' => 500,
    //                 'message' => $e->getMessage()
    //             ]);
    //         }
    //     }
    // }
}
