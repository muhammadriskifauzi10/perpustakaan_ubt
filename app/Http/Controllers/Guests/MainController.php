<?php

namespace App\Http\Controllers\Guests;

use App\Http\Controllers\Controller;
use App\Models\Aplikasi;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Pengunjung;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class MainController extends Controller
{
    public function index()
    {
        $aplikasi = Aplikasi::find(1);

        $data = [
            'judul' => 'Daftar Buku',
            'aplikasi' => $aplikasi
        ];

        return view('contents.guests.daftarbuku.main', $data);
    }

    public function datatabledaftarbuku()
    {
        $daftarbuku = Buku::with([
            'kategoribuku',
            'penulisbuku',
            'penerbitbuku'
        ])
            ->orderBy('id', 'DESC')
            ->where('status', 1)
            ->get();

        $output = [];

        foreach ($daftarbuku as $row) {

            $aksi = '
                <div class="d-flex align-items-center justify-content-center gap-1">
                    <a href="' . route('detailbuku', encrypt($row->id)) . '" class="btn btn-warning d-flex align-items-center gap-2 fw-bold">
                        <i class="fa fa-eye"></i>
                    </a>
                </div>
            ';

            $output[] = [
                'aksi'          => $aksi,
                'judul'         => $row->title ? ucwords($row->title) : '',
                'penulis'       => $row->penulisbuku->nama ?? $row->author ?? '',
                'penerbit'      => $row->penerbitbuku->nama ?? '',
                'kategori'      => $row->kategoribuku->nama ?? '',
                'tahun_terbit'  => $row->publish_year ?? '',
                'jumlah_buku'   => $row->jumlah_buku ?? 0,
                'buku_dipinjam' => $row->buku_dipinjam ?? 0,
                'cover' => "/img/cover/" . $row->image,
                'id' => route('detailbuku', encrypt($row->id))
            ];
        }

        return response()->json([
            'data' => $output
        ]);
    }

    public function show($id)
    {
        $aplikasi = Aplikasi::find(1);
        $id = decrypt($id);

        if (!Buku::where('id', $id)->exists()) {
            abort(404);
        }

        $buku = Buku::where('id', $id)->first();

        $peminjaman = Peminjaman::with([
            'detail' => function ($query) use ($buku) {
                $query->where('buku_id', $buku->id);
            }
        ])
            ->where('status', 1)
            ->whereHas('detail', function ($query) use ($buku) {
                $query->where('buku_id', $buku->id);
            })
            ->orderByDesc('tanggal_pinjam')
            ->get();

        $data = [
            'judul' => 'Detail Buku',
            'aplikasi' => $aplikasi,
            'buku' => $buku,
            'peminjaman' => $peminjaman
        ];

        return view('contents.guests.daftarbuku.detail', $data);
    }
    public function pengunjung()
    {
        $data = [
            'judul' => 'Pengunjung'
        ];

        return view('contents.guests.pengunjung', $data);
    }
    public function postpengunjung()
    {
        $jenis_pengunjung = htmlspecialchars(request()->input('jenis_pengunjung', true));
        $dosen_nidn = htmlspecialchars(request()->input('dosen_nidn', true));
        $mahasiswa_nim = htmlspecialchars(request()->input('mahasiswa_nim', true));
        $nama_pengunjung = htmlspecialchars(request()->input('nama_pengunjung', true));

        if ($jenis_pengunjung == "Dosen") {
            $rulenidn_dosen = "required";
            $rulennim_mahasiswa = "";

            $no_identitas = $dosen_nidn;
        } else if ($jenis_pengunjung == "Mahasiswa") {
            $rulenidn_dosen = "";
            $rulennim_mahasiswa = "required";

            $no_identitas = $mahasiswa_nim;
        } else {
            $rulenidn_dosen = "";
            $rulennim_mahasiswa = "";

            $no_identitas = "";
        }

        $validator = Validator::make(request()->all(), [
            'dosen_nidn' => $rulenidn_dosen,
            'mahasiswa_nim' => $rulennim_mahasiswa,
            'jenis_pengunjung' => [
                function ($attribute, $value, $fail) {
                    if ($value == "Jenis Pengunjung") {
                        $fail('Jenis pengunjung wajib dipilih');
                    }
                },
            ],
            'nama_pengunjung' => 'required',
        ], [
            'dosen_nidn.required' => 'NIDN Dosen wajib diisi',
            'mahasiswa_nim.required' => 'Nim Mahasiswa wajib diisi',
            'nama_pengunjung.required' => 'Nama pengunjung wajib diisi',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $model_pengunjung = new Pengunjung();
            $model_pengunjung->no_identitas = $no_identitas;
            $model_pengunjung->tanggal_pengunjung = date('Y-m-d H:i:s');
            $model_pengunjung->nama_pengunjung = $nama_pengunjung;
            $model_pengunjung->jenis_pengunjung = $jenis_pengunjung;
            $post = $model_pengunjung->save();

            if ($post) {
                $pengunjung = Pengunjung::where('id', $model_pengunjung->id)->first();

                if (pengunjung::where('jenis_pengunjung', $pengunjung->jenis_pengunjung)->where('no_identitas', $pengunjung->no_identitas)->exists()) {
                    pengunjung::where('jenis_pengunjung', $pengunjung->jenis_pengunjung)->where('no_identitas', $pengunjung->no_identitas)->update([
                        'nama_pengunjung' => $nama_pengunjung,
                    ]);
                }

                DB::commit();
                return redirect('/')->with('success', 'Pengunjung berhasil ditambahkan!');
            }
        } catch (Exception $e) {
            DB::rollBack();
            echo $e->getMessage();
        }
    }
}
