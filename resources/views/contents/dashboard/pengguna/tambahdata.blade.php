@extends('templates.dashboard.main')

@section('contents')
    <div class="container-fluid">
        <h1 class="mt-4">Tambah Buku</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('pengguna') }}">Kembali</a></li>
            <li class="breadcrumb-item active" aria-current="page">Tambah Pengguna</li>
        </ol>
        <div class="card mb-4 border-1 border-primary">
            <div class="card-body">
                <form action="{{ route('pengguna.create') }}" method="POST" autocomplete="off">
                    @csrf
                    {{-- role --}}
                    <div class="row mb-3">
                        <label for="role" class="col-xl-2 col-form-label fw-bold">Role <sup
                                class="text-danger">*</sup></label>
                        <div class="col-xl-10">
                            <select name="role" class="form-select form-select-2 @error('role') is-invalid @enderror"
                                style="width: 100%" id="role">
                                <option>Pilih Role</option>
                                @foreach ($role as $row)
                                    <option value="{{ $row->id }}" {{ old('role') == $row->id ? 'selected' : '' }}>
                                        {{ $row->role }}
                                    </option>
                                @endforeach
                            </select>
                            @error('role')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                    {{-- nama pengguna --}}
                    <div class="row mb-3">
                        <label for="nama_pengguna" class="col-xl-2 col-form-label fw-bold">Nama Pengguna <sup
                                class="text-danger">*</sup></label>
                        <div class="col-xl-10">
                            <input type="text" name="nama_pengguna"
                                class="form-control @error('nama_pengguna') is-invalid @enderror"
                                placeholder="Masukkan nama pengguna" value="{{ old('nama_pengguna') }}" id="nama_pengguna"
                                autofocus />
                            @error('nama_pengguna')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                    {{-- password --}}
                    <div class="row mb-3">
                        <label for="password" class="col-xl-2 col-form-label fw-bold">Kata Sandi <sup
                                class="text-danger">*</sup></label>
                        <div class="col-xl-10">
                            <input type="password" name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Masukkan kata sandi" id="password" />
                            @error('password')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                    {{-- password confirmation --}}
                    <div class="row mb-3">
                        <label for="password_confirmation" class="col-xl-2 col-form-label fw-bold">Ulangi Kata Sandi <sup
                                class="text-danger">*</sup></label>
                        <div class="col-xl-10">
                            <input type="password" name="password_confirmation"
                                class="form-control @error('password_confirmation') is-invalid @enderror"
                                placeholder="Masukkan password_confirmation buku" id="password_confirmation" />
                            @error('password_confirmation')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-end">
                        <button type="submit" class="btn btn-success" id="btn-submit">
                            <i class="fa fa-send me-1"></i> Daftar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('myscripts')
    <script>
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
    </script>
@endpush
