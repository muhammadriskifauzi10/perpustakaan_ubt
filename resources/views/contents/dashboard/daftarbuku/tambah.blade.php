@extends('templates.dashboard.main')

@section('contents')
    <div class="container-fluid">

        <h1 class="mt-4">Tambah Buku</h1>

        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item">
                <a href="{{ route('daftarbuku') }}">Daftar Buku</a>
            </li>
            <li class="breadcrumb-item active">Tambah Buku</li>
        </ol>

        {{-- Tabs --}}
        <ul class="nav nav-tabs mb-3" id="bukuTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="buku-tab" data-bs-toggle="tab" data-bs-target="#buku" type="button"
                    role="tab">
                    <i class="fa fa-plus me-1"></i>
                    Buku
                </button>
            </li>

            <li class="nav-item" role="presentation">
                <button class="nav-link" id="kategori-tab" data-bs-toggle="tab" data-bs-target="#kategori-pane"
                    type="button" role="tab">

                    <i class="fa fa-plus me-1"></i>
                    Kategori Buku
                </button>
            </li>

            <li class="nav-item" role="presentation">
                <button class="nav-link" id="penulis-tab" data-bs-toggle="tab" data-bs-target="#penulis-pane" type="button"
                    role="tab">

                    <i class="fa fa-plus me-1"></i>
                    Penulis Buku
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="penerbit-tab" data-bs-toggle="tab" data-bs-target="#penerbit-pane"
                    type="button" role="tab">

                    <i class="fa fa-plus me-1"></i>
                    Penerbit Buku
                </button>
            </li>

            <li class="nav-item" role="presentation">
                <button class="nav-link" id="order-tab" data-bs-toggle="tab" data-bs-target="#order-pane" type="button"
                    role="tab">

                    <i class="fa fa-plus me-1"></i>
                    Order Buku
                </button>
            </li>
        </ul>

        <div class="tab-content" id="bukuTabContent">

            {{-- TAB 1: TAMBAH BUKU --}}
            <div class="tab-pane fade show active" id="buku" role="tabpanel">
                <div class="card mb-4 border-1 border-dark">
                    <div class="card-body">
                        <form action="{{ route('daftarbuku.create') }}" method="POST" autocomplete="off"
                            enctype="multipart/form-data">
                            @csrf
                            {{-- isbn --}}
                            <div class="row mb-3">
                                <label for="isbn" class="col-xl-2 col-form-label fw-bold">
                                    ISBN <sup class="text-danger">*</sup>
                                </label>

                                <div class="col-xl-10">
                                    <textarea name="isbn" class="form-control @error('isbn') is-invalid @enderror" placeholder="Masukkan ISBN buku"
                                        id="isbn" autofocus>{{ old('isbn') }}</textarea>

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
                                        placeholder="Masukkan kode buku" id="kode_buku" style="height: 100px;">{{ old('kode_buku') }}</textarea>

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
                                    <input type="text" name="judul"
                                        class="form-control @error('judul') is-invalid @enderror"
                                        placeholder="Masukkan judul buku" value="{{ old('judul') }}" id="judul" />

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
                                        <option value="Fiksi" {{ old('jenis_buku') == 'Fiksi' ? 'selected' : '' }}>Fiksi
                                        </option>
                                        <option value="Non Fiksi" {{ old('jenis_buku') == 'Non Fiksi' ? 'selected' : '' }}>
                                            Non
                                            Fiksi</option>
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
                                            <option value="{{ $row->id }}"
                                                @if (old('kategori') == $row->id) selected @endif>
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
                                    <select name="penulis"
                                        class="form-select form-select-2 @error('penulis') is-invalid @enderror"
                                        style="width: 100%" id="penulis">

                                        <option value="">Pilih penulis</option>

                                        @foreach ($penulis as $row)
                                            <option value="{{ $row->id }}"
                                                @if (old('penulis') == $row->id) selected @endif>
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
                                            <option value="{{ $row->id }}"
                                                @if (old('penerbit') == $row->id) selected @endif>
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
                                    <input type="text" name="tahun"
                                        class="form-control @error('tahun') is-invalid @enderror" id="tahunterbitpicker"
                                        placeholder="Masukkan tahun terbit" value="{{ old('tahun') }}" />

                                    @error('tahun')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- cover --}}
                            <div class="row mb-3">
                                <label for="cover" class="col-xl-2 col-form-label fw-bold">
                                    Cover Buku <sup class="text-danger">*</sup>
                                </label>

                                <div class="col-xl-10">
                                    <small class="text-danger">
                                        Ekstensi file: JPG/JPEG/PNG
                                    </small>

                                    <input type="file" name="cover"
                                        class="form-control @error('cover') is-invalid @enderror" id="cover"
                                        accept=".jpg,.jpeg,.png">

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

            {{-- TAB 2: KATEGORI BUKU --}}
            <div class="tab-pane fade" id="kategori-pane" role="tabpanel">
                <div class="card mb-4 border-1 border-dark">
                    <div class="card-body">
                        <form action="{{ route('kategoribuku.createkategoribuku') }}" method="POST" autocomplete="off">
                            @csrf
                            <div class="row mb-3">
                                <label for="kategoribuku" class="col-xl-2 col-form-label fw-bold">
                                    Kategori Buku <sup class="text-danger">*</sup>
                                </label>
                                <div class="col-xl-10">
                                    <input type="text" name="kategoribuku"
                                        class="form-control @error('kategoribuku') is-invalid @enderror"
                                        placeholder="Masukkan kategori buku" value="{{ old('kategoribuku') }}"
                                        id="kategoribuku">

                                    @error('kategoribuku')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-success" id="btn-submit-kategori">
                                    <i class="fa fa-send me-1"></i> Simpan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- TAB 3: PENULIS BUKU --}}
            <div class="tab-pane fade" id="penulis-pane" role="tabpanel">
                <div class="card mb-4 border-1 border-dark">
                    <div class="card-body">
                        <form action="{{ route('penulisbuku.createpenulisbuku') }}" method="POST" autocomplete="off">
                            @csrf
                            <div class="row mb-3">
                                <label for="penulisbuku" class="col-xl-2 col-form-label fw-bold">
                                    Penulis Buku <sup class="text-danger">*</sup>
                                </label>
                                <div class="col-xl-10">
                                    <input type="text" name="penulisbuku"
                                        class="form-control @error('penulisbuku') is-invalid @enderror"
                                        placeholder="Masukkan penulis buku" value="{{ old('penulisbuku') }}"
                                        id="penulisbuku">

                                    @error('penulisbuku')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-success" id="btn-submit-penulis">
                                    <i class="fa fa-send me-1"></i> Simpan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- TAB 3: PENERBIT BUKU --}}
            <div class="tab-pane fade" id="penerbit-pane" role="tabpanel">
                <div class="card mb-4 border-1 border-dark">
                    <div class="card-body">
                        <form action="{{ route('penerbitbuku.createpenerbitbuku') }}" method="POST" autocomplete="off">
                            @csrf
                            <div class="row mb-3">
                                <label for="penerbitbuku" class="col-xl-2 col-form-label fw-bold">
                                    Penerbit Buku <sup class="text-danger">*</sup>
                                </label>
                                <div class="col-xl-10">
                                    <input type="text" name="penerbitbuku"
                                        class="form-control @error('penerbitbuku') is-invalid @enderror"
                                        placeholder="Masukkan penerbit buku" value="{{ old('penerbitbuku') }}"
                                        id="penerbitbuku">

                                    @error('penerbitbuku')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-success" id="btn-submit-penerbit">
                                    <i class="fa fa-send me-1"></i> Simpan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- TAB 3: ORDER BUKU --}}
            <div class="tab-pane fade" id="order-pane" role="tabpanel">
                <div class="card mb-4 border-1 border-dark">
                    <div class="card-body">
                        <form action="{{ route('orderbuku.createorderbuku') }}" method="POST">
                            @csrf
                            {{-- tanggal order --}}
                            <div class="row mb-3">
                                <label for="tanggal_order" class="col-xl-2 col-form-label fw-bold">Tanggal
                                    Order</label>

                                <div class="col-xl-10">
                                    <input type="date" name="tanggal_order"
                                        class="form-control @error('tanggal_order') is-invalid @enderror"
                                        value="{{ date('Y-m-d') }}" required>
                                    @error('tanggal_order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- tanggal diterima --}}
                            <div class="row mb-3">
                                <label for="tanggal_diterima" class="col-xl-2 col-form-label fw-bold">Tanggal
                                    Diterima</label>

                                <div class="col-xl-10">
                                    <input type="date" name="tanggal_diterima"
                                        class="form-control @error('tanggal_diterima') is-invalid @enderror"
                                        value="{{ date('Y-m-d') }}" required>
                                    @error('tanggal_diterima')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- buku --}}
                            <div class="row mb-3">
                                <label for="buku" class="col-xl-2 col-form-label fw-bold">
                                    Buku <sup class="text-danger">*</sup>
                                </label>

                                <div class="col-xl-10">
                                    <select name="buku"
                                        class="form-select form-select-2 @error('buku') is-invalid @enderror"
                                        style="width: 100%" id="buku">
                                        <option value="">Pilih Buku</option>
                                        @foreach (\App\Models\Buku::orderby('id', 'DESC')->get() as $row)
                                            <option value="{{ $row->id }}"
                                                @if (old('buku') == $row->id) selected @endif>
                                                {{ ucwords($row->title) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('buku')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- jumlah buku --}}
                            <div class="row mb-3">
                                <label for="jumlah_buku" class="col-xl-2 col-form-label fw-bold">Jumlah Buku</label>

                                <div class="col-xl-10">
                                    <input type="number" name="jumlah_buku"
                                        class="form-control @error('jumlah_buku') is-invalid @enderror" min="1"
                                        value="1" required>
                                    @error('jumlah_buku')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-success" id="btn-submit-order">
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

            // Datepicker Tahun Terbit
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

            $("#btn-submit-kategori").on("click", function() {
                $("#btn-submit-kategori").html(`
                    <div class="spinner-border text-light" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    `)
                setTimeout(function() {
                    $("#btn-submit-kategori").prop("disabled", true)
                }, 1);
            })

            $("#btn-submit-penulis").on("click", function() {
                $("#btn-submit-penulis").html(`
                    <div class="spinner-border text-light" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    `)
                setTimeout(function() {
                    $("#btn-submit-penulis").prop("disabled", true)
                }, 1);
            })

            $("#btn-submit-penerbit").on("click", function() {
                $("#btn-submit-penerbit").html(`
                    <div class="spinner-border text-light" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    `)
                setTimeout(function() {
                    $("#btn-submit-penerbit").prop("disabled", true)
                }, 1);
            })

            $("#btn-submit-order").on("click", function() {
                $("#btn-submit-order").html(`
                    <div class="spinner-border text-light" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    `)
                setTimeout(function() {
                    $("#btn-submit-order").prop("disabled", true)
                }, 1);
            })
        });
    </script>
@endpush
