<?php

namespace App\Http\Controllers\Dashboard\Peminjamanbuku;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Daftaranggota;
use App\Models\kategoribuku;
use App\Models\Peminjamandetail;
use App\Models\Peminjamman;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class TambahpeminjamanbukuController extends Controller
{
    public function index()
    {
        $kategoribuku = kategoribuku::all();
        $data = [
            'judul' => 'tambah Buku',
            'kategoribuku' => $kategoribuku
        ];

        return view('contents.dashboard.peminjamanbuku.tambahdata', $data);
    }
    // public function create()
    // {
    //     // $tanggalkembali = htmlspecialchars(request()->input('tanggalkembali', true));
    //     $mahasiswa_nim = request()->input('mahasiswa_nim');
    //     $isbn = request()->input('isbn');
    //     // $kategori = htmlspecialchars(request()->input('kategori', true));
    //     // $judul = htmlspecialchars(request()->input('judul', true));
    //     $buku = Buku::where('isbn', $isbn)->first();
    //     // if ($buku) {
    //     //     if (Peminjamman::where('mahasiswa_nim', $mahasiswa_nim)->where('buku_id', $buku->id)->exists()) {
    //     //         return redirect()->back()->with('warning', 'Opps, 1 mahasiswa hanya dapat meminjam 1 judul buku!');
    //     //     }
    //     // }



    //     $validator = Validator::make(request()->all(), [
    //         // 'tanggalkembali' => ['required'],
    //         'mahasiswa_nim' => [
    //             'required',
    //             function ($attribute, $value, $fail) {
    //                 if (!Daftaranggota::where('no_identitas', $value)->exists()) {
    //                     $fail('NIM mahasiswa tidak divalid');
    //                 }
    //             },
    //         ],
    //         'isbn' => [
    //             'required',
    //             // function ($attribute, $value, $fail) {
    //             //     if (!Buku::where('isbn', $value)->exists()) {
    //             //         $fail('ISBN tidak divalid');
    //             //     }
    //             // },
    //             // function ($attribute, $value, $fail) {
    //             //     if (Buku::where('isbn', $value)->whereColumn('buku_ready', '>=', 'jumlah_buku')->exists()) {
    //             //         $fail('Sisa buku habis');
    //             //     }
    //             // },
    //         ],
    //         // 'kategori' => [
    //         //     function ($attribute, $value, $fail) {
    //         //         if (!kategoribuku::where('id', (int)$value)->exists()) {
    //         //             $fail('Kategori buku wajib dipilih');
    //         //         }
    //         //     },
    //         // ],
    //         // 'judul' => [
    //         //     function ($attribute, $value, $fail) {
    //         //         if (!Buku::where('id', (int)$value)->exists()) {
    //         //             $fail('Buku wajib dipilih');
    //         //         }
    //         //     },
    //         // ],
    //     ], [
    //         // 'tanggalkembali.required' => 'Lama pinjam wajib diisi',
    //         'mahasiswa_nim.required' => 'NIM mahasiswa wajib diisi',
    //         'isbn.required' => 'ISBN wajib diisi',
    //     ]);

    //     if ($validator->fails()) {
    //         return redirect()
    //             ->back()
    //             ->withErrors($validator)
    //             ->withInput();
    //     }
    //     try {
    //         DB::transaction(function () use ($mahasiswa_nim, $buku, $isbn) {
    //             if (!Peminjamman::where('mahasiswa_nim', $mahasiswa_nim)->exists()) {
    //                 $peminjaman = new Peminjamman();
    //                 $peminjaman->mahasiswa_nim = $mahasiswa_nim;
    //                 $peminjaman->save();
    //             }

    //             $tanggalpinjam = date('Y-m-d');

    //             for ($i = 0; $i < count($isbn); $i++) {
    //                 if (Buku::where('isbn', $isbn[$i])->exists()) {
    //                     $buku_detail = Buku::where('isbn', $isbn[$i])->first();

    //                     DB::table('peminjamandetails')->insert([
    //                         'mahasiswa_nim' => $mahasiswa_nim,
    //                         'buku_id' => $buku_detail->id,
    //                         'tanggal_pinjam' => $tanggalpinjam,
    //                         'tanggal_kembali' => date('Y-m-d', strtotime($tanggalpinjam . ' +7 days')),
    //                         'created_at' => date('Y-m-d H:i:s'),
    //                         'updated_at' => date('Y-m-d H:i:s')
    //                     ]);

    //                     Buku::where('isbn', $isbn[$i])->update([
    //                         'buku_dipinjam' => $buku->buku_dipinjam + 1
    //                     ]);
    //                 }
    //             }
    //         });
    //         return redirect()->route('peminjamanbuku')->with('success', 'Peminjaman buku berhasil ditambahkan!');
    //     } catch (Exception $e) {
    //         echo $e->getMessage();
    //         // return redirect()->back()->with('warning', 'Opps, terjadi kesalahan!');
    //     }
    // }
    // ajax request
    // public function getdaftarbukufromkategori()
    // {
    //     try {
    //         if (request()->ajax()) {
    //             $kategori = htmlspecialchars(request()->input('kategori', true));

    //             if (kategoribuku::where('id', $kategori)->exists()) {
    //                 $buku = Buku::where('kategoribuku_id', $kategori)->get();

    //                 $optionbuku = [];
    //                 foreach ($buku as $row) {
    //                     $optionbuku[] = '<option value="' . $row->id . '">' . ucwords($row->judul) . '</option>';
    //                 }

    //                 $dataHTML = implode(" ", $optionbuku);

    //                 return response()->json([
    //                     'status' => 200,
    //                     'data' => [
    //                         'dataHTML' => $dataHTML
    //                     ],
    //                 ]);
    //             } else {
    //                 return response()->json([
    //                     'status' => 404,
    //                     'message' => 'Opps, terjadi kesalahan!'
    //                 ]);
    //             }
    //         } else {
    //             return response()->json([
    //                 'status' => 404,
    //                 'message' => 'Opps, terjadi kesalahan!'
    //             ]);
    //         }
    //     } catch (Exception $e) {
    //         return response()->json([
    //             'status' => 404,
    //             'message' => 'Opps, terjadi kesalahan!'
    //         ]);
    //     }
    // }
    public function getdatabukufromisbn()
    {
        try {
            if (request()->ajax()) {
                $isbn = htmlspecialchars(request()->input('isbn', true));

                if (Buku::where('isbn', $isbn)->exists()) {
                    $buku = Buku::where('isbn', $isbn)->first();
                    $kategori = kategoribuku::where('id', $buku->kategoribuku_id)->first();
                    if ($kategori) {
                        $kategori_nama = $kategori->nama;
                    } else {
                        $kategori_nama = '';
                    }

                    $dataHTML = '
                    <div class="col-xl-10 mb-3">
                        <div class="table-responsive">
                            <table class="table table-info m-0">
                                <tbody>
                                    <tr>
                                        <td style="text-align: left">Judul Buku</td>
                                        <td width="20" style="text-align: right;">:</td>
                                        <td style="text-align: left">' . ucwords($buku->judul) . '</td>
                                    </tr>
                                    <tr>
                                        <td style="text-align: left">Kategori Buku</td>
                                        <td width="20" style="text-align: right;">:</td>
                                        <td style="text-align: left">' . ucwords($kategori_nama) . '</td>
                                    </tr>
                                    <tr>
                                        <td style="text-align: left">Penulis</td>
                                        <td width="20" style="text-align: right;">:</td>
                                        <td style="text-align: left">' . ucwords($buku->penulis) . '</td>
                                    </tr>
                                    <tr>
                                        <td style="text-align: left">Tahun Terbit</td>
                                        <td width="20" style="text-align: right;">:</td>
                                        <td style="text-align: left">' . $buku->tahun_terbit . '</td>
                                    </tr>
                                    <tr>
                                        <td style="text-align: left">Sisa Buku</td>
                                        <td width="20" style="text-align: right;">:</td>
                                        <td style="text-align: left">' . $buku->jumlah_buku - $buku->buku_dipinjam . '</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    ';

                    return response()->json([
                        'status' => 200,
                        'data' => [
                            'dataHTML' => $dataHTML
                        ],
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
                'message' => $e->getMessage()
            ]);
        }
    }
    public function getdatabukufromisbnpeminjamanbuku()
    {
        $jenis_anggota = htmlspecialchars(request()->input('jenis_anggota', true));
        $no_identitas = htmlspecialchars(request()->input('no_identitas', true));
        $isbn = htmlspecialchars(request()->input('isbn', true));
        try {
            if (request()->ajax()) {

                $error = 0;
                
                if ($jenis_anggota == "Jenis Anggota") {
                    $error++;
                    $messageerror['jenis_anggota_error'] = 'Jenis anggota wajib dipilih';
                }

                if ($no_identitas == "") {
                    $error++;

                    if ($jenis_anggota == "Dosen") {
                        $messageerror['no_identitas_error'] = 'NIDN Dosen wajib diisi';
                    } else if ($jenis_anggota == "Mahasiswa") {
                        $messageerror['no_identitas_error'] = 'Nim Mahasiswa wajib diisi';
                    }
                } else if (!Daftaranggota::where('jenis_anggota', $jenis_anggota)->where('no_identitas', $no_identitas)->exists()) {
                    $error++;

                    if ($jenis_anggota == "Dosen") {
                        $messageerror['no_identitas_error'] = 'NIDN Dosen tidak valid';
                    } else if ($jenis_anggota == "Mahasiswa") {
                        $messageerror['no_identitas_error'] = 'Nim Mahasiswa tidak valid';
                    }
                }

                if ($isbn == "") {
                    $error++;
                    $messageerror['isbn_error'] = 'ISBN wajib diisi';
                } else {
                    $buku = Buku::where('isbn', $isbn)->first();
                    if ($buku) {
                        if (Peminjamandetail::where('no_identitas', $no_identitas)->where('buku_id', $buku->id)->where('status', 1)->exists()) {
                            $error++;
                            $messageerror['isbn_error'] = 'Buku ini sudah dipinjam';
                        } else if (Buku::where('isbn', $isbn)->whereColumn('buku_dipinjam', '>=', 'jumlah_buku')->exists()) {
                            $error++;
                            $messageerror['isbn_error'] = 'Sisa buku habis';
                        }
                    } else {
                        $error++;
                        $messageerror['isbn_error'] = 'ISBN tidak valid';
                    }
                }

                if ($error == 0) {
                    $buku = Buku::where('isbn', $isbn)->first();
                    $kategori = kategoribuku::where('id', $buku->kategoribuku_id)->first();
                    if ($kategori) {
                        $kategori_nama = $kategori->nama;
                    } else {
                        $kategori_nama = '';
                    }

                    // peminjaman
                    if (!Peminjamman::where('no_identitas', $no_identitas)->exists()) {
                        $daftaranggota = Daftaranggota::where('jenis_anggota', $jenis_anggota)->where('no_identitas', $no_identitas)->first();

                        $modelpeminjaman = new Peminjamman();
                        $modelpeminjaman->no_identitas = $daftaranggota->no_identitas;
                        $modelpeminjaman->jenis_anggota = $daftaranggota->jenis_anggota;
                        $modelpeminjaman->nama_peminjam = $daftaranggota->nama;
                        $modelpeminjaman->save();
                    }

                    $tanggalpinjam = date('Y-m-d');
                    $buku_detail = Buku::where('isbn', $isbn)->first();

                    // peminjaman detail
                    $modeldetailpeminjamanbuku = new Peminjamandetail();
                    $modeldetailpeminjamanbuku->no_identitas = $no_identitas;
                    $modeldetailpeminjamanbuku->buku_id = $buku_detail->id;
                    $modeldetailpeminjamanbuku->tanggal_pinjam = $tanggalpinjam;
                    $modeldetailpeminjamanbuku->tanggal_kembali = date('Y-m-d', strtotime($tanggalpinjam . ' +7 days'));
                    $modeldetailpeminjamanbuku->save();

                    // buku
                    Buku::where('isbn', $isbn)->update([
                        'buku_dipinjam' => $buku_detail->buku_dipinjam + 1
                    ]);

                    $databuku = [
                        'id' => $modeldetailpeminjamanbuku->id,
                        'judul' => ucwords($buku->judul),
                        'kategori_nama' => ucwords($kategori_nama),
                        'penulis' => ucwords($buku->penulis),
                        'tahun_terbit' => $buku->tahun_terbit,
                        'tanggal_pinjam' => $tanggalpinjam,
                        'tanggal_kembali' => date('Y-m-d', strtotime($tanggalpinjam . ' +7 days')),
                    ];

                    return response()->json([
                        'status' => 200,
                        'message' => 'Peminjaman buku berhasil ditambahkan',
                        'data' => [
                            // 'dataHTML' => $dataHTML,
                            'databuku' => $databuku,
                        ]
                    ]);
                } else {
                    return response()->json([
                        'status' => 422,
                        'message' => $messageerror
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
                'message' => $e->getMessage()
            ]);
        }
    }
}
