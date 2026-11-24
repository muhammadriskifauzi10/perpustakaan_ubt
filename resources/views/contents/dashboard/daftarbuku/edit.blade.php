@extends('templates.dashboard.main')

@section('contents')
    <div class="container-fluid">
        <h1 class="mt-4">Edit Buku</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('daftarbuku') }}">Daftar Buku</a></li>
            <li class="breadcrumb-item active">Edit Buku</li>
        </ol>
        <div class="card mb-4 border-1 border-primary">
            <div class="card-body">
                <form action="{{ route('daftarbuku.update', encrypt($buku->id)) }}" method="POST" autocomplete="off"
                    enctype="multipart/form-data">
                    @method('PUT')
                    @csrf
                    {{-- isbn --}}
                    <div class="row mb-3">
                        <label for="judul" class="col-xl-2 col-form-label fw-bold">ISBN <sup
                                class="text-danger">*</sup></label>
                        <div class="col-xl-10">
                            <p class="m-0 mb-1">ISBN Lama: <span class="fw-bold">{{ $buku->isbn }}</span></p>
                            <textarea name="isbn" class="form-control @error('isbn') is-invalid @enderror" placeholder="Masukkan ISBN buku"
                                id="isbn" autofocus>{{ old('isbn', $buku->isbn) }}</textarea>
                            @error('isbn')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                    {{-- kode_buku --}}
                    <div class="row mb-3">
                        <label for="kode_buku" class="col-xl-2 col-form-label fw-bold">Kode Buku <sup
                                class="text-danger">*</sup></label>
                        <div class="col-xl-10">
                            <textarea name="kode_buku" class="form-control @error('kode_buku') is-invalid @enderror"
                                placeholder="Masukkan kode buku" id="kode_buku" style="height: 100px;">{{ old('kode_buku', $buku->kode_buku) }}</textarea>
                            @error('kode_buku')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                    {{-- kategori --}}
                    <div class="row mb-3">
                        <label for="judul" class="col-xl-2 col-form-label fw-bold">Kategori Buku <sup
                                class="text-danger">*</sup></label>
                        <div class="col-xl-10">
                            <select name="kategori"
                                class="form-select form-select-2 @error('kategori') is-invalid @enderror"
                                style="width: 100%">
                                <option>Pilih kategori</option>
                                @foreach ($kategoribuku as $row)
                                    <option value="{{ $row->id }}"
                                        {{ $row->id == $buku->kategoribuku_id ? 'selected' : '' }}>
                                        {{ ucwords($row->nama) }}</option>
                                @endforeach
                            </select>
                            @error('kategori')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                    {{-- judul buku --}}
                    <div class="row mb-3">
                        <label for="judul" class="col-xl-2 col-form-label fw-bold">Judul Buku <sup
                                class="text-danger">*</sup></label>
                        <div class="col-xl-10">
                            <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror"
                                placeholder="Masukkan judul buku" value="{{ old('judul', $buku->judul) }}" autofocus />
                            @error('judul')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                    {{-- penulis buku --}}
                    <div class="row mb-3">
                        <label for="penulis" class="col-xl-2 col-form-label fw-bold">Penulis Buku <sup
                                class="text-danger">*</sup></label>
                        <div class="col-xl-10">
                            <input type="text" name="penulis" class="form-control @error('penulis') is-invalid @enderror"
                                placeholder="Masukkan penulis buku" value="{{ old('penulis', $buku->penulis) }}" />
                            @error('penulis')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                    {{-- penerbit buku --}}
                    <div class="row mb-3">
                        <label for="penerbit" class="col-xl-2 col-form-label fw-bold">Penerbit Buku <sup
                                class="text-danger">*</sup></label>
                        <div class="col-xl-10">
                            <input type="text" name="penerbit"
                                class="form-control @error('penerbit') is-invalid @enderror"
                                placeholder="Masukkan Penerbit buku" value="{{ old('penerbit', $buku->penerbit) }}"
                                id="penerbit" />
                            @error('penerbit')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                    {{-- tahun terbit --}}
                    <div class="row mb-3">
                        <label for="tahun" class="col-xl-2 col-form-label fw-bold">Tahun Terbit <sup
                                class="text-danger">*</sup></label>
                        <div class="col-xl-10">
                            <input type="text" name="tahun" class="form-control @error('tahun') is-invalid @enderror"
                                id="tahunterbitpicker" placeholder="Masukkan tahun terbit"
                                value="{{ old('tahun', $buku->tahun_terbit) }}" />
                            @error('tahun')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                    {{-- jumlah buku --}}
                    <div class="row mb-3">
                        <label for="jumlah" class="col-xl-2 col-form-label fw-bold">Jumlah Buku <sup
                                class="text-danger">*</sup></label>
                        <div class="col-xl-10">
                            <p class="m-0 mb-1">Buku Dipinjam: <span class="fw-bold">{{ $buku->buku_dipinjam }}</span></p>
                            <input type="number" name="jumlah" class="form-control @error('jumlah') is-invalid @enderror"
                                placeholder="Masukkan jumlah buku" value="{{ old('jumlah', $buku->jumlah_buku) }}" />
                            @error('jumlah')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                    {{-- cover --}}
                    <div class="mb-3 row">
                        <label for="jumlah" class="col-xl-2 col-form-label fw-bold">Cover Buku <sup
                                class="text-danger">*</sup></label>
                        <div class="col-xl-10">
                            <div class="row">
                                <div class="col-xl-2 text-center">
                                    <img src="{{ asset('img/cover/' . $buku->cover) }}" alt="Cover Buku"
                                        class="img-fluid" style="max-width: 100px;">
                                </div>
                                <div class="col-xl-10">
                                    <small class="text-danger">Ekstensi file: JPG/JPEG/PNG</small>
                                    <input type="file" name="cover"
                                        class="form-control @error('cover') is-invalid @enderror" id="cover">
                                    @error('cover')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-end">
                        <button type="submit" class="btn btn-success" id="btn-submit">
                            <i class="fa fa-send me-1"></i> Edit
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
            $('#tahunterbitpicker').datepicker({
                format: "yyyy",
                viewMode: "years",
                minViewMode: "years",
                autoclose: true
            });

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
