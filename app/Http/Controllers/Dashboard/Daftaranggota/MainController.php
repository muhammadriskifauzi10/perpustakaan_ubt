<?php

namespace App\Http\Controllers\Dashboard\Daftaranggota;

use App\Http\Controllers\Controller;
use App\Models\Daftaranggota;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class MainController extends Controller
{
    public function index()
    {
        $data = [
            'judul' => 'Daftar Anggota'
        ];

        return view('contents.dashboard.daftaranggota.main', $data);
    }
    public function datatabledaftaranggota()
    {
        $daftaranggota = Daftaranggota::orderBy('id', 'DESC')->get();

        $output = [];
        $no = 1;
        foreach ($daftaranggota as $row) {
            $aksi = '
            <div class="d-flex align-items-center justify-content-center gap-1">
                <a href="' . route('daftaranggota.edit', encrypt($row->id)) . '" class="btn btn-warning d-flex align-items-center">
                    <i class="fa fa-edit"></i>
                </a>
            </div>
            ';

            $output[] = [
                'no' => $no++,
                'jenis_anggota' => $row->jenis_anggota ? ucwords($row->jenis_anggota) : '-',
                'nama' => $row->nama ? ucwords($row->nama) : '-',
                'no_identitas' => $row->no_identitas ? ucwords($row->no_identitas) : '-',
                'tempat_lahir' => $row->tempat_lahir ? ucwords($row->tempat_lahir) : '-',
                'alamat' => $row->alamat ? nl2br($row->alamat) : '-',
                'no_hp' => $row->no_hp ? ucwords($row->no_hp) : '-',
                'aksi' => $aksi
            ];
        }
        return response()->json([
            'data' => $output
        ]);
    }
    public function tambahdaftaranggota()
    {
        $data = [
            'judul' => 'Tambah Daftar Anggota'
        ];

        return view('contents.dashboard.daftaranggota.tambahdata', $data);
    }
    public function create()
    {
        $jenis_anggota = htmlspecialchars(request()->input('jenis_anggota', true));
        $dosen_nidn = htmlspecialchars(request()->input('dosen_nidn', true));
        $mahasiswa_nim = htmlspecialchars(request()->input('mahasiswa_nim', true));
        $nama = htmlspecialchars(request()->input('nama', true));
        $tempat_lahir = htmlspecialchars(request()->input('tempat_lahir', true));
        $tanggal_lahir = htmlspecialchars(request()->input('tanggal_lahir', true));
        $no_hp = htmlspecialchars(request()->input('no_hp', true));
        $alamat = htmlspecialchars(request()->input('alamat', true));

        if ($jenis_anggota == "Dosen") {
            $rulennim_mahasiswa = "";
            $no_identitas = $dosen_nidn;

            if (Daftaranggota::where('jenis_anggota', $jenis_anggota)->where('no_identitas', $no_identitas)->exists()) {
                $rulenidn_dosen = "required|unique:daftar_anggota,no_identitas";
            } else {
                $rulenidn_dosen = "required";
            }
        } else if ($jenis_anggota == "Mahasiswa") {
            $rulenidn_dosen = "";
            $no_identitas = $mahasiswa_nim;

            if (Daftaranggota::where('jenis_anggota', $jenis_anggota)->where('no_identitas', $no_identitas)->exists()) {
                $rulennim_mahasiswa = "required|unique:daftar_anggota,no_identitas";
            } else {
                $rulennim_mahasiswa = "required";
            }
        } else {
            $rulenidn_dosen = "";
            $rulennim_mahasiswa = "";

            $no_identitas = "";
        }

        $validator = Validator::make(request()->all(), [
            'dosen_nidn' => $rulenidn_dosen,
            'mahasiswa_nim' => $rulennim_mahasiswa,
            'jenis_anggota' => [
                function ($attribute, $value, $fail) {
                    if ($value == "Jenis Anggota") {
                        $fail('Jenis anggota wajib dipilih');
                    }
                },
            ],
            'nama' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'no_hp' => 'required',
            'alamat' => 'required',
        ], [
            'dosen_nidn.required' => 'NIDN Dosen wajib diisi',
            'dosen_nidn.unique' => 'Anggota sudah terdaftar',
            'mahasiswa_nim.required' => 'Nim Mahasiswa wajib diisi',
            'mahasiswa_nim.unique' => 'Anggota sudah terdaftar',
            'nama.required' => 'Nama wajib diisi',
            'tempat_lahir.required' => 'Tempat lahir wajib diisi',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi',
            'tanggal_lahir.date' => 'Tanggal lahir tidak valid',
            'no_hp.required' => 'No HP wajib diisi',
            'alamat.required' => 'Alamat wajib diisi',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $model_daftaranggota = new Daftaranggota();
            $model_daftaranggota->jenis_anggota = $jenis_anggota;
            $model_daftaranggota->nama = $nama;
            $model_daftaranggota->no_identitas = $no_identitas;
            $model_daftaranggota->tempat_lahir = $tempat_lahir;
            $model_daftaranggota->tanggal_lahir = $tanggal_lahir;
            $model_daftaranggota->alamat = $alamat;
            $model_daftaranggota->no_hp = $no_hp;
            $post = $model_daftaranggota->save();

            if ($post) {
                DB::commit();

                return redirect()->route('daftaranggota')->with('success', 'Daftar anggota berhasil ditambahkan!');
            }
        } catch (Exception $e) {
            DB::rollBack();
            echo $e->getMessage();
        }
    }
    public function edit($id)
    {
        $id = decrypt($id);

        if (!Daftaranggota::where('id', $id)->exists()) {
            abort(404);
        }

        $daftar_anggota = Daftaranggota::where('id', $id)->first();

        $data = [
            'judul' => 'Edit Daftar Anggota',
            'daftar_anggota' => $daftar_anggota
        ];

        return view('contents.dashboard.daftaranggota.edit', $data);
    }
    public function update($id)
    {
        $id_lama = decrypt($id);

        if (!Daftaranggota::where('id', $id_lama)->exists()) {
            abort(404);
        }
        $daftar_anggota = Daftaranggota::where('id', $id_lama)->first();

        $jenis_anggota = htmlspecialchars(request()->input('jenis_anggota', true));
        $dosen_nidn = htmlspecialchars(request()->input('dosen_nidn', true));
        $mahasiswa_nim = htmlspecialchars(request()->input('mahasiswa_nim', true));
        $nama = htmlspecialchars(request()->input('nama', true));
        $tempat_lahir = htmlspecialchars(request()->input('tempat_lahir', true));
        $tanggal_lahir = htmlspecialchars(request()->input('tanggal_lahir', true));
        $no_hp = htmlspecialchars(request()->input('no_hp', true));
        $alamat = htmlspecialchars(request()->input('alamat', true));

        if ($jenis_anggota == "Dosen") {
            $rulennim_mahasiswa = "";
            $no_identitas = $dosen_nidn;

            if (Daftaranggota::where('jenis_anggota', $jenis_anggota)->where('no_identitas', $no_identitas)->exists()) {
                if ($daftar_anggota->jenis_anggota == $jenis_anggota && $daftar_anggota->no_identitas == $no_identitas) {
                    $rulenidn_dosen = "required";
                } else {
                    $rulenidn_dosen = "required|unique:daftar_anggota,no_identitas";
                }
            } else {
                $rulenidn_dosen = "required";
            }
        } else if ($jenis_anggota == "Mahasiswa") {
            $rulenidn_dosen = "";
            $no_identitas = $mahasiswa_nim;

            if (Daftaranggota::where('jenis_anggota', $jenis_anggota)->where('no_identitas', $no_identitas)->exists()) {
                if ($daftar_anggota->jenis_anggota == $jenis_anggota && $daftar_anggota->no_identitas == $no_identitas) {
                    $rulennim_mahasiswa = "required";
                } else {
                    $rulennim_mahasiswa = "required|unique:daftar_anggota,no_identitas";
                }
            } else {
                $rulennim_mahasiswa = "required";
            }
        } else {
            $rulenidn_dosen = "";
            $rulennim_mahasiswa = "";

            $no_identitas = "";
        }

        $validator = Validator::make(request()->all(), [
            'dosen_nidn' => $rulenidn_dosen,
            'mahasiswa_nim' => $rulennim_mahasiswa,
            'jenis_anggota' => [
                function ($attribute, $value, $fail) {
                    if ($value == "Jenis Anggota") {
                        $fail('Jenis anggota wajib dipilih');
                    }
                },
            ],
            'nama' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'no_hp' => 'required',
            'alamat' => 'required',
        ], [
            'dosen_nidn.required' => 'NIDN Dosen wajib diisi',
            'dosen_nidn.unique' => 'Anggota sudah terdaftar',
            'mahasiswa_nim.required' => 'Nim Mahasiswa wajib diisi',
            'mahasiswa_nim.unique' => 'Anggota sudah terdaftar',
            'nama.required' => 'Nama wajib diisi',
            'tempat_lahir.required' => 'Tempat lahir wajib diisi',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi',
            'tanggal_lahir.date' => 'Tanggal lahir tidak valid',
            'no_hp.required' => 'No HP wajib diisi',
            'alamat.required' => 'Alamat wajib diisi',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $update = Daftaranggota::where('id', $id_lama)->update([
                'jenis_anggota' => $jenis_anggota,
                'nama' => $nama,
                'no_identitas' => $no_identitas,
                'tempat_lahir' => $tempat_lahir,
                'tanggal_lahir' => $tanggal_lahir,
                'alamat' => $alamat,
                'no_hp' => $no_hp
            ]);

            if ($update) {
                DB::commit();

                return redirect()->route('daftaranggota')->with('success', 'Daftar anggota berhasil ditambahkan!');
            }
        } catch (Exception $e) {
            DB::rollBack();
            echo $e->getMessage();
        }
    }
}
