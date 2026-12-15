@extends('templates.dashboard.main')

@section('contents')
    <div class="container-fluid">

        <h1 class="mt-4">{{ $judul }}</h1>

        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item">
                <a href="{{ route('daftarkatalogpublikasi') }}">Daftar Katalog Publikasi</a>
            </li>
            <li class="breadcrumb-item active">Tambah Katalog Publikasi</li>
        </ol>

        <div class="card mb-4 border-1 border-dark">
            <div class="card-body">
                <form action="{{ route('daftarkatalogpublikasi.create') }}" method="POST" autocomplete="off"
                    enctype="multipart/form-data">
                    @csrf
                    {{-- description --}}
                    <div class="row mb-3">
                        <label for="description" class="col-xl-2 col-form-label fw-bold">
                            Deskripsi <sup class="text-danger">*</sup>
                        </label>

                        <div class="col-xl-10">
                            <textarea name="description" class="form-control @error('description') is-invalid @enderror"
                                placeholder="Masukkan deskripsi" id="description" style="height: 100px;">{{ old('description') }}</textarea>

                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- judul --}}
                    <div class="row mb-3">
                        <label for="title" class="col-xl-2 col-form-label fw-bold">
                            Judul <sup class="text-danger">*</sup>
                        </label>

                        <div class="col-xl-10">
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                                placeholder="Masukkan judul" value="{{ old('title') }}" id="title" />

                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- jenis publikasi --}}
                    <div class="row mb-3">
                        <label for="jenis_publikasi" class="col-xl-2 col-form-label fw-bold">
                            Jenis Publikasi <sup class="text-danger">*</sup>
                        </label>

                        <div class="col-xl-10">
                            <select name="jenis_publikasi"
                                class="form-select form-select-2 @error('jenis_publikasi') is-invalid @enderror"
                                style="width: 100%" id="jenis_publikasi">
                                <option value="Ebook" {{ old('jenis_publikasi') == 'Ebook' ? 'selected' : '' }}>
                                    Ebook
                                </option>
                                <option value="Jurnal" {{ old('jenis_publikasi') == 'Jurnal' ? 'selected' : '' }}>
                                    Jurnal
                                </option>
                                <option value="Prosiding" {{ old('jenis_publikasi') == 'Prosiding' ? 'selected' : '' }}>
                                    Prosiding
                                </option>
                            </select>

                            @error('jenis_publikasi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- link --}}
                    <div class="row mb-3">
                        <label for="link" class="col-xl-2 col-form-label fw-bold">
                            Link <sup class="text-danger">*</sup>
                        </label>

                        <div class="col-xl-10">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fa fa-link me-1"></i> URL
                                </span>

                                <input type="text" name="link"
                                    class="form-control @error('link') is-invalid @enderror"
                                    placeholder="https://example.com" value="{{ old('link') }}" id="link" />
                            </div>

                            @error('link')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- cover --}}
                    <div class="row mb-3">
                        <label for="cover" class="col-xl-2 col-form-label fw-bold">
                            Cover <sup class="text-danger">*</sup>
                        </label>

                        <div class="col-xl-10">
                            <small class="text-danger">
                                Ekstensi file: JPG/JPEG/PNG
                            </small>

                            <input type="file" name="cover" class="form-control @error('cover') is-invalid @enderror"
                                id="cover" accept=".jpg,.jpeg,.png">

                            @error('cover')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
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
        $(document).ready(function() {
            let activeTab = @json(session('active_tab'));

            if (activeTab) {
                let tabButton = document.querySelector(
                    '[data-bs-target="#' + activeTab + '"]'
                );

                if (tabButton) {
                    let tab = new bootstrap.Tab(tabButton);
                    tab.show();
                }
            }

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
        });
    </script>
@endpush
