@extends('templates.guests.main')

@section('mystyles')
    <style>
        .jumbotron {
            background: url('/img/jumbotron.jpg') no-repeat center center;
            background-size: cover;
            position: relative;
            overflow: hidden;
            border-bottom-left-radius: 50px;
            border-bottom-right-radius: 50px;
        }

        .jumbotron .overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.6);
            z-index: 1;
        }

        .jumbotron .col-xl-6 {
            position: relative;
            z-index: 2;
        }
    </style>
@endsection

@section('contents')
    <div class="jumbotron p-4">
        <div class="overlay"></div>
        <div class="col-xl-6 m-auto text-center">
            <a href="/" class="text-decoration-none">
                <img src="{{ asset('img/brand/brand.png') }}" alt="Brand" class="img-fluid rounded-circle mb-3"
                    style="max-width: 90px;">
            </a>
            <h2 class="mb-3 text-light">Perpustakaan Stikes Columbia Asia</h2>
            <p class="lead m-0 text-light">Selamat datang di perpustakaan kami</p>
        </div>
    </div>

    <div class="container-fluid mt-4">
        <div class="row">
            <div class="col-xl-8 m-auto">
                <div class="card mb-4 border-1 border-primary">
                    <div class="card-body">
                        <form action="{{ route('pengunjung.postpengunjung') }}" method="POST" autocomplete="off"
                            enctype="multipart/form-data">
                            @csrf
                            {{-- jenis pengunjung --}}
                            <div class="row mb-3">
                                <label for="jenis_pengunjung" class="col-xl-2 col-form-label fw-bold">Jenis Pengunjung <sup
                                        class="text-danger">*</sup></label>
                                <div class="col-xl-10">
                                    <select name="jenis_pengunjung"
                                        class="form-select @error('jenis_pengunjung') is-invalid @enderror form-select-2"
                                        id="jenis_pengunjung" onchange="jenisPengunjung()">
                                        <option selected>Jenis Pengunjung</option>
                                        <option value="Dosen" {{ old('jenis_pengunjung') == 'Dosen' ? 'selected' : '' }}>
                                            Dosen</option>
                                        <option value="Mahasiswa"
                                            {{ old('jenis_pengunjung') == 'Mahasiswa' ? 'selected' : '' }}>
                                            Mahasiswa</option>
                                    </select>
                                    @error('jenis_pengunjung')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            {{-- nidn dosen --}}
                            <div class="row mb-3" id="dosen" style="display: none">
                                <label for="dosen_nidn" class="col-xl-2 col-form-label fw-bold">NIDN Dosen <sup
                                        class="text-danger">*</sup></label>
                                <div class="col-xl-10">
                                    <input type="text" name="dosen_nidn"
                                        class="form-control @error('dosen_nidn') is-invalid @enderror"
                                        placeholder="Masukkan NIDN Dosen" value="{{ old('dosen_nidn') }}" id="dosen_nidn">
                                    @error('dosen_nidn')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            {{-- nim mahasiswa --}}
                            <div class="row mb-3" id="mahasiswa" style="display: none">
                                <label for="mahasiswa_nim" class="col-xl-2 col-form-label fw-bold">NIM Mahasiswa <sup
                                        class="text-danger">*</sup></label>
                                <div class="col-xl-10">
                                    <input type="text" name="mahasiswa_nim"
                                        class="form-control @error('mahasiswa_nim') is-invalid @enderror"
                                        placeholder="Masukkan NIM Mahasiswa" value="{{ old('mahasiswa_nim') }}"
                                        id="mahasiswa_nim" />
                                    @error('mahasiswa_nim')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            {{-- nama pengunjung --}}
                            <div class="row mb-3">
                                <label for="nama_pengunjung" class="col-xl-2 col-form-label fw-bold">Nama Pengunjung
                                    <sup class="text-danger">*</sup></label>
                                <div class="col-xl-10">
                                    <input type="text" name="nama_pengunjung"
                                        class="form-control @error('nama_pengunjung') is-invalid @enderror"
                                        placeholder="Masukkan nama pengunjung" value="{{ old('nama_pengunjung') }}"
                                        id="nama_pengunjung" />
                                    @error('nama_pengunjung')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-end">
                                <button type="submit" class="btn btn-success" id="btn-submit">
                                    <i class="fa fa-send me-1"></i> Simpan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('myscripts')
    <script>
        jenisPengunjung()

        $(document).ready(function() {
            $("#btn-submit").on("click", function() {
                $("#btn-submit").html(`
                        <div class="spinner-border spinner-border-sm" role="status">
                              <span class="visually-hidden">Loading...</span>
                        </div>
                    `)
                setTimeout(function() {
                    $("#btn-submit").prop("disabled", true)
                }, 1);
            })
        });

        function jenisPengunjung() {
            const pengujung = $("#jenis_pengunjung").val()

            if (pengujung == "Dosen") {
                $("#dosen").show()
                $("#mahasiswa").hide()
            } else if (pengujung == "Mahasiswa") {
                $("#dosen").hide()
                $("#mahasiswa").show()
            } else {
                $("#dosen").hide()
                $("#mahasiswa").hide()
            }
        }
    </script>
@endpush
