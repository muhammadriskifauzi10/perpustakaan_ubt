@extends('templates.dashboard.main')

@section('contents')
    <div class="container-fluid">
        <h1 class="mt-4">Tambah Daftar Anggota</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('daftaranggota') }}">Tambah Daftar Anggota</a></li>
            <li class="breadcrumb-item active">Tambah Daftar Anggota</li>
        </ol>
        <div class="card mb-4 border-1 border-primary">
            <div class="card-body">
                <form action="{{ route('daftaranggota.update', encrypt($daftar_anggota->id)) }}" method="POST"
                    autocomplete="off">
                    @method('PUT')
                    @csrf
                    {{-- jenis anggota --}}
                    <div class="row mb-3">
                        <label for="jenis_anggota" class="col-xl-2 col-form-label fw-bold">Jenis Anggota <sup
                                class="text-danger">*</sup></label>
                        <div class="col-xl-10">
                            <select name="jenis_anggota"
                                class="form-select @error('jenis_anggota') is-invalid @enderror form-select-2"
                                id="jenis_anggota" onchange="jenisAnggota()">
                                <option selected>Jenis Anggota</option>
                                <option value="Dosen"
                                    {{ old('jenis_anggota', $daftar_anggota->jenis_anggota) == 'Dosen' ? 'selected' : '' }}>
                                    Dosen</option>
                                <option value="Mahasiswa"
                                    {{ old('jenis_anggota', $daftar_anggota->jenis_anggota) == 'Mahasiswa' ? 'selected' : '' }}>
                                    Mahasiswa</option>
                            </select>
                            @error('jenis_anggota')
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
                                placeholder="Masukkan NIDN Dosen"
                                value="{{ old('dosen_nidn', $daftar_anggota->no_identitas) }}" id="dosen_nidn">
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
                                placeholder="Masukkan NIM Mahasiswa"
                                value="{{ old('mahasiswa_nim', $daftar_anggota->no_identitas) }}" id="mahasiswa_nim" />
                            @error('mahasiswa_nim')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    {{-- nama --}}
                    <div class="row mb-3">
                        <label for="nama" class="col-xl-2 col-form-label fw-bold">Nama <sup
                                class="text-danger">*</sup></label>
                        <div class="col-xl-10">
                            <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                                placeholder="Masukkan nama anggota" value="{{ old('nama', $daftar_anggota->nama) }}"
                                id="nama" />
                            @error('nama')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    {{-- tempat lahir --}}
                    <div class="row mb-3">
                        <label for="tempat_lahir" class="col-xl-2 col-form-label fw-bold">Tempat Lahir <sup
                                class="text-danger">*</sup></label>
                        <div class="col-xl-10">
                            <input type="text" name="tempat_lahir"
                                class="form-control @error('tempat_lahir') is-invalid @enderror"
                                placeholder="Masukkan tempat lahir"
                                value="{{ old('tempat_lahir', $daftar_anggota->tempat_lahir) }}" id="tempat_lahir" />
                            @error('tempat_lahir')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    {{-- tanggal lahir --}}
                    <div class="row mb-3">
                        <label for="tanggal_lahir" class="col-xl-2 col-form-label fw-bold">Tanggal Lahir <sup
                                class="text-danger">*</sup></label>
                        <div class="col-xl-10">
                            <input type="date" name="tanggal_lahir"
                                class="form-control @error('tanggal_lahir') is-invalid @enderror"
                                value="{{ old('tanggal_lahir', $daftar_anggota->tanggal_lahir) }}" id="tanggal_lahir" />
                            @error('tanggal_lahir')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    {{-- no hp --}}
                    <div class="row mb-3">
                        <label for="no_hp" class="col-xl-2 col-form-label fw-bold">No HP <sup
                                class="text-danger">*</sup></label>
                        <div class="col-xl-10">
                            <input type="text" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror"
                                placeholder="Masukkan No HP" value="{{ old('no_hp', $daftar_anggota->no_hp) }}"
                                id="no_hp" />
                            @error('no_hp')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    {{-- alamat --}}
                    <div class="row mb-3">
                        <label for="alamat" class="col-xl-2 col-form-label fw-bold">Alamat <sup
                                class="text-danger">*</sup></label>
                        <div class="col-xl-10">
                            <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror" placeholder="Masukkan alamat"
                                id="alamat">{{ old('alamat', $daftar_anggota->alamat) }}</textarea>
                            @error('alamat')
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
@endsection

@push('myscripts')
    <script>
        jenisAnggota()

        $(document).ready(function() {
            $("#btn-submit").on("click", function() {
                $("#btn-submit").html(`
                    <div class="spinner-border text-light" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    `)
                setTimeout(function() {
                    $("#btn-submit").prop("disabled", true)
                }, 1);
            })
        })

        function jenisAnggota() {
            const jenis_anggota = $("#jenis_anggota").val()

            if (jenis_anggota == "Dosen") {
                $("#dosen").show()
                $("#mahasiswa").hide()
            } else if (jenis_anggota == "Mahasiswa") {
                $("#dosen").hide()
                $("#mahasiswa").show()
            } else {
                $("#dosen").hide()
                $("#mahasiswa").hide()
            }
        }
    </script>
@endpush
