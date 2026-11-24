@extends('templates.dashboard.main')

@section('contents')
    <div class="container-fluid">
        <h1 class="mt-4">Tambah Buku</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('daftarbuku') }}">Daftar Buku</a></li>
            <li class="breadcrumb-item active">Tambah Buku</li>
        </ol>
        <div class="mb-2">
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahkategoriModal"
                id="showmodal">
                <i class="fa fa-plus me-1"></i>
                Kategori Buku
            </button>
        </div>
        <div class="card mb-4 border-1 border-primary">
            <div class="card-body">
                <form action="{{ route('daftarbuku.create') }}" method="POST" autocomplete="off"
                    enctype="multipart/form-data">
                    @csrf
                    {{-- isbn --}}
                    <div class="row mb-3">
                        <label for="isbn" class="col-xl-2 col-form-label fw-bold">ISBN <sup
                                class="text-danger">*</sup></label>
                        <div class="col-xl-10">
                            <textarea name="isbn" class="form-control @error('isbn') is-invalid @enderror" placeholder="Masukkan ISBN buku"
                                id="isbn" autofocus>{{ old('isbn') }}</textarea>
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
                                placeholder="Masukkan kode buku" id="kode_buku" style="height: 100px;">{{ old('kode_buku') }}</textarea>
                            @error('kode_buku')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                    {{-- kategori --}}
                    <div class="row mb-3">
                        <label for="kategori" class="col-xl-2 col-form-label fw-bold">Kategori Buku <sup
                                class="text-danger">*</sup></label>
                        <div class="col-xl-10">
                            <select name="kategori"
                                class="form-select form-select-2 @error('kategori') is-invalid @enderror"
                                style="width: 100%" id="kategori">
                                <option>Pilih kategori</option>
                                @foreach ($kategoribuku as $row)
                                    <option value="{{ $row->id }}" @if (old('kategori') == $row->id) selected @endif>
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
                                placeholder="Masukkan judul buku" value="{{ old('judul') }}" id="judul" />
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
                                placeholder="Masukkan penulis buku" value="{{ old('penulis') }}" id="penulis" />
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
                                placeholder="Masukkan Penerbit buku" value="{{ old('penerbit') }}" id="penerbit" />
                            @error('penerbit')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                    {{-- tahun terbit --}}
                    <div class="row mb-3">
                        <label for="tahunterbitpicker" class="col-xl-2 col-form-label fw-bold">Tahun Terbit <sup
                                class="text-danger">*</sup></label>
                        <div class="col-xl-10">
                            <input type="text" name="tahun" class="form-control @error('tahun') is-invalid @enderror"
                                id="tahunterbitpicker" placeholder="Masukkan tahun terbit" value="{{ old('tahun') }}" />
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
                            <input type="number" name="jumlah"
                                class="form-control @error('jumlah') is-invalid @enderror"
                                placeholder="Masukkan jumlah buku" value="{{ old('jumlah', 1) }}" id="jumlah" />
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
                    <div class="d-flex align-items-center justify-content-end">
                        <button type="submit" class="btn btn-success" id="btn-submit">
                            <i class="fa fa-send me-1"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="tambahkategoriModal" tabindex="-1" aria-labelledby="tambahkategoriModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" onsubmit="simpankategoribuku(event)" autocomplete="off">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Kategori Buku</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <label for="kategoribuku" class="form-label fw-600">Kategori Buku <sup
                            class="text-danger">*</sup></label>
                    <input type="text" name="kategoribuku" class="form-control" placeholder="Masukkan kategori buku"
                        id="kategoribuku" />
                    <div class="invalid-feedback"></div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success" id="btn-submit-modal">
                        <i class="fa fa-send me-1"></i>
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('myscripts')
    <script>
        $(document).ready(function() {
            // $(":input").keypress(function(event) {
            //     if (event.which == '10' || event.which == '13') {
            //         event.preventDefault();
            //     }
            // });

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

        function simpankategoribuku(e) {
            e.preventDefault()

            $("#btn-submit-modal").html(`
                <div class="spinner-border text-light" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            `)

            $("#btn-submit-modal").prop("disabled", true)

            const formdata = new FormData()
            formdata.append('kategori', $("#kategoribuku").val())

            $.ajax({
                url: "{{ route('daftarbuku.tambahkategoribuku') }}",
                type: "POST",
                data: formdata,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status === 201) {
                        $("#kategoribuku").removeClass("is-invalid");
                        $("#kategoribuku").val("");
                        $("#kategoribuku").next().text("");

                        Swal.fire({
                            text: response.message,
                            icon: "success"
                        });

                        setTimeout(function() {
                            location.reload()
                        }, 800)
                    } else if (response.status === 422) {
                        // cek kategori buku
                        if ("kategori" in response.error) {
                            $("#kategoribuku").addClass("is-invalid");
                            $("#kategoribuku").next().text(response.error["kategori"]);
                        }
                    } else {
                        $("#kategoribuku").removeClass("is-invalid");
                        $("#kategoribuku").next().text("");

                        Swal.fire({
                            text: response.message,
                            icon: "error"
                        });
                    }

                    $("#btn-submit-modal").prop("disabled", false)
                    $("#btn-submit-modal").html(`
                        <i class="fa fa-send me-1"></i>
                            Simpan
                    `)
                },
            });
        }
    </script>
@endpush
