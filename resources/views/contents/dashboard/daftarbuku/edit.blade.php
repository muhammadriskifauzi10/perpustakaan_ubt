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
                        <label for="isbn" class="col-xl-2 col-form-label fw-bold">
                            ISBN <sup class="text-danger">*</sup>
                        </label>

                        <div class="col-xl-10">
                            <textarea name="isbn" class="form-control @error('isbn') is-invalid @enderror" placeholder="Masukkan ISBN buku"
                                id="isbn" autofocus>{{ old('isbn', $buku->isbn_issn) }}</textarea>

                            @error('isbn')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- kode --}}
                    <div class="row mb-3">
                        <label for="kode_buku" class="col-xl-2 col-form-label fw-bold">
                            Kode Buku <sup class="text-danger">*</sup>
                        </label>

                        <div class="col-xl-10">
                            <textarea name="kode_buku" class="form-control @error('kode_buku') is-invalid @enderror"
                                placeholder="Masukkan kode buku" id="kode_buku" style="height: 100px;">{{ old('kode_buku', $buku->kode_buku) }}</textarea>

                            @error('kode_buku')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- judul --}}
                    <div class="row mb-3">
                        <label for="judul" class="col-xl-2 col-form-label fw-bold">
                            Judul Buku <sup class="text-danger">*</sup>
                        </label>

                        <div class="col-xl-10">
                            <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror"
                                placeholder="Masukkan judul buku" value="{{ old('judul', $buku->title) }}" id="judul" />

                            @error('judul')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- jenis buku --}}
                    <div class="row mb-3">
                        <label for="jenis_buku" class="col-xl-2 col-form-label fw-bold">
                            Jenis Buku <sup class="text-danger">*</sup>
                        </label>

                        <div class="col-xl-10">
                            <select name="jenis_buku"
                                class="form-select form-select-2 @error('jenis_buku') is-invalid @enderror"
                                style="width: 100%" id="jenis_buku">
                                <option value="Buku">Buku</option>
                                <option value="Novel">Novel</option>
                            </select>

                            @error('jenis_buku')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- kategori --}}
                    <div class="row mb-3">
                        <label for="kategori" class="col-xl-2 col-form-label fw-bold">
                            Kategori <sup class="text-danger">*</sup>
                        </label>

                        <div class="col-xl-10">
                            <select name="kategori"
                                class="form-select form-select-2 @error('kategori') is-invalid @enderror"
                                style="width: 100%" id="kategori">

                                <option value="">Pilih kategori</option>

                                @foreach ($kategoribuku as $row)
                                    <option value="{{ $row->id }}" @if (old('kategori', $buku->kategoribuku_id) == $row->id) selected @endif>
                                        {{ ucwords($row->nama) }}
                                    </option>
                                @endforeach
                            </select>

                            @error('kategori')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- penulis --}}
                    <div class="row mb-3">
                        <label for="penulis" class="col-xl-2 col-form-label fw-bold">
                            Penulis <sup class="text-danger">*</sup>
                        </label>

                        <div class="col-xl-10">
                            <select name="penulis" class="form-select form-select-2 @error('penulis') is-invalid @enderror"
                                style="width: 100%" id="penulis">

                                <option value="">Pilih penulis</option>

                                @foreach ($penulis as $row)
                                    <option value="{{ $row->id }}" @if (old('penulis') == $row->id) selected @endif>
                                        {{ ucwords($row->nama) }}
                                    </option>
                                @endforeach
                            </select>

                            @error('penulis')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- penerbit --}}
                    <div class="row mb-3">
                        <label for="penerbit" class="col-xl-2 col-form-label fw-bold">
                            Penerbit <sup class="text-danger">*</sup>
                        </label>

                        <div class="col-xl-10">
                            <select name="penerbit"
                                class="form-select form-select-2 @error('penerbit') is-invalid @enderror"
                                style="width: 100%" id="penerbit">

                                <option value="">Pilih penerbit</option>

                                @foreach ($penerbit as $row)
                                    <option value="{{ $row->id }}" @if (old('penerbit') == $row->id) selected @endif>
                                        {{ ucwords($row->nama) }}
                                    </option>
                                @endforeach
                            </select>

                            @error('penerbit')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- tahun terbit --}}
                    <div class="row mb-3">
                        <label for="tahunterbitpicker" class="col-xl-2 col-form-label fw-bold">
                            Tahun Terbit <sup class="text-danger">*</sup>
                        </label>

                        <div class="col-xl-10">
                            <input type="text" name="tahun" class="form-control @error('tahun') is-invalid @enderror"
                                id="tahunterbitpicker" placeholder="Masukkan tahun terbit"
                                value="{{ old('tahun') }}" />

                            @error('tahun')
                                <div class="invalid-feedback">{{ $message }}</div>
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
                                    <img src="{{ asset('img/cover/' . $buku->image) }}" alt="Cover Buku"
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

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-success" id="btn-submit">
                            <i class="fa fa-send me-1"></i> Simpan
                        </button>
                    </div>
                </form>
                <form action="" method="POST" autocomplete="off" enctype="multipart/form-data">
                    @method('PUT')
                    @csrf
                    {{-- judul buku --}}
                    <div class="row mb-3">
                        <label for="judul" class="col-xl-2 col-form-label fw-bold">Judul Buku <sup
                                class="text-danger">*</sup></label>
                        <div class="col-xl-10">
                            <input type="text" name="judul"
                                class="form-control @error('judul') is-invalid @enderror"
                                placeholder="Masukkan judul buku" value="{{ old('judul', $buku->title) }}" autofocus />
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
                            <input type="text" name="penulis"
                                class="form-control @error('penulis') is-invalid @enderror"
                                placeholder="Masukkan penulis buku" value="{{ old('penulis', $buku->author) }}" />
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
                                placeholder="Masukkan Penerbit buku" value="{{ old('penerbit', $buku->publish_name) }}"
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
                            <input type="text" name="tahun"
                                class="form-control @error('tahun') is-invalid @enderror" id="tahunterbitpicker"
                                placeholder="Masukkan tahun terbit" value="{{ old('tahun', $buku->publish_year) }}" />
                            @error('tahun')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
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
