<?php

namespace App\Http\Controllers\Dashboard\Publikasi;

use App\Http\Controllers\Controller;
use App\Models\Publikasi;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class MainController extends Controller
{
    public function index()
    {
        $data = [
            'judul' => 'Daftar Katalog Publikasi'
        ];

        return view('contents.dashboard.publikasi.main', $data);
    }
    public function datatabledaftarkatalogpublikasi()
    {
        $jenis_publikasi = request()->input('jenis_publikasi');

        $daftarpublikasi = Publikasi::when($jenis_publikasi, function ($query) use ($jenis_publikasi) {
            $query->where('jenis_publikasi', $jenis_publikasi);
        })
            ->orderBy('id', 'DESC')->where('status', 1)->get();

        $output = [];
        $no = 1;
        foreach ($daftarpublikasi as $row) {
            $aksi = '
            <div class="d-flex align-items-center justify-content-center gap-1">
                <a href="' . route('daftarkatalogpublikasi.edit', encrypt($row->id)) . '" class="btn btn-warning fw-bold d-flex align-items-center justify-content-center" data-bs-toggle="tooltip" title="Edit Daftar Publikasi" style="width: 40px;">
                    <i class="fa fa-edit"></i>
                </a>
            </div>
            ';

            $output[] = [
                'aksi'          => $aksi,
                'title'         => $row->title ? ucwords($row->title) : '',
                'jenis_publikasi'      => $row->jenis_publikasi ?? '',
                'description'       => $row->description ?? nl2br($row->description) ?? '',
                'link'         => $row->link ? '<a href="' . $row->link . '" class="text-decoration-none fw-bold" target="_blank">Lihat File</a>' : '',
            ];
        }
        return response()->json([
            'data' => $output
        ]);
    }
    public function tambah()
    {
        $data = [
            'judul' => 'Tambah Katalog Publikasi',
        ];

        return view('contents.dashboard.publikasi.tambah', $data);
    }
    public function create()
    {
        $description = request()->input('description');
        $title = request()->input('title');
        $jenis_publikasi = request()->input('jenis_publikasi');
        $link = request()->input('link');
        $cover     = request()->file('cover');

        $validator = Validator::make(request()->all(), [
            'description'     => 'required',
            'title'           => 'required',
            'jenis_publikasi' => 'required|in:Ebook,Jurnal,Prosiding',
            'link'            => 'required|url',
            'cover'           => 'required|mimes:jpg,jpeg,png|max:800',
        ], [
            'description.required'     => 'Deskripsi wajib diisi',

            'title.required'           => 'Judul publikasi wajib diisi',

            'jenis_publikasi.required' => 'Jenis publikasi wajib dipilih',
            'jenis_publikasi.in'       => 'Jenis publikasi tidak valid',

            'link.required'            => 'Link publikasi wajib diisi',
            'link.url'                 => 'Format link publikasi tidak valid',

            'cover.required' => 'Cover publikasi wajib diupload',
            'cover.mimes'     => 'Ekstensi file hanya mendukung format JPG/JPEG/PNG',
            'cover.max'       => 'Maksimal ukuran file hanya 800 KB',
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
            $post = Publikasi::create([
                'title' => $title,
                'jenis_publikasi' => $jenis_publikasi,
                'description' => $description,
                'link' => $link,
                'operator_id'    => auth()->user()->id,
            ]);

            if ($post) {
                if ($cover) {
                    $time = time();
                    $basePath = $_SERVER['DOCUMENT_ROOT'] . "/img";

                    // Foto KTP
                    $fotocoverName = null;
                    if (request()->hasFile('cover')) {
                        $path = "$basePath/coverpublikasi/";

                        if (!file_exists($path)) {
                            mkdir($path, 0777, true);
                        }

                        $fotocoverName = $time . '.' . $cover->getClientOriginalExtension();

                        $cover->move($path, $fotocoverName);
                    }
                } else {
                    $fotocoverName = 'default.png';
                }

                Publikasi::where('id', $post->id)->update([
                    'image' => $fotocoverName
                ]);


                DB::commit();
                return redirect()->back()->with('success', 'Publikasi berhasil ditambahkan!');
            }
        } catch (Exception $e) {
            DB::rollBack();
            echo $e->getMessage();
        }
    }
    public function edit($id)
    {
        $id = decrypt($id);

        if (!Publikasi::where('id', $id)->exists()) {
            abort(404);
        }

        $publikasi = publikasi::findorfail($id);

        $data = [
            'judul' => 'Edit publikasi',
            'publikasi' => $publikasi
        ];

        return view('contents.dashboard.publikasi.edit', $data);
    }
    public function update($id)
    {
        $id = decrypt($id);
        if (!Publikasi::where('id', $id)->exists()) {
            abort(404);
        }

        $publikasi = Publikasi::where('id', $id)->first();

        $description = request()->input('description');
        $title = request()->input('title');
        $jenis_publikasi = request()->input('jenis_publikasi');
        $link = request()->input('link');
        $cover     = request()->file('cover');

        $validator = Validator::make(request()->all(), [
            'description'     => 'required',
            'title'           => 'required',
            'jenis_publikasi' => 'required|in:Ebook,Jurnal,Prosiding',
            'link'            => 'required|url',
            'cover'           => 'nullable|mimes:jpg,jpeg,png|max:800',
        ], [
            'description.required'     => 'Deskripsi wajib diisi',

            'title.required'           => 'Judul publikasi wajib diisi',

            'jenis_publikasi.required' => 'Jenis publikasi wajib dipilih',
            'jenis_publikasi.in'       => 'Jenis publikasi tidak valid',

            'link.required'            => 'Link publikasi wajib diisi',
            'link.url'                 => 'Format link publikasi tidak valid',

            'cover.mimes'     => 'Ekstensi file hanya mendukung format JPG/JPEG/PNG',
            'cover.max'       => 'Maksimal ukuran file hanya 800 KB',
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
            $post = Publikasi::where('id', $publikasi->id)->update([
                'title' => $title,
                'jenis_publikasi' => $jenis_publikasi,
                'description' => $description,
                'link' => $link,
                'operator_id'    => auth()->user()->id,
            ]);

            if ($post) {
                if ($cover) {
                    $time = time();
                    $basePath = $_SERVER['DOCUMENT_ROOT'] . "/img";

                    // Foto KTP
                    $fotocoverName = null;
                    if (request()->hasFile('cover')) {
                        $path = "$basePath/coverpublikasi/";

                        if (!file_exists($path)) {
                            mkdir($path, 0777, true);
                        }

                        $fotocoverName = $time . '.' . $cover->getClientOriginalExtension();

                        $cover->move($path, $fotocoverName);
                    }
                } else {
                    $fotocoverName = $publikasi->image;
                }

                Publikasi::where('id', $publikasi->id)->update([
                    'image' => $fotocoverName
                ]);


                DB::commit();
                return redirect()->back()->with('success', 'Publikasi berhasil ditambahkan!');
            }
        } catch (Exception $e) {
            DB::rollBack();
            echo $e->getMessage();
        }
    }
}
