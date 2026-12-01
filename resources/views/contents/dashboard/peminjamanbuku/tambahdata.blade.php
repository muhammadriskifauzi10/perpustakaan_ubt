@extends('templates.dashboard.main')

@section('contents')
    <div class="container-fluid">
        <h1 class="mt-4">{{ $judul }}</h1>

        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item">
                <a href="{{ route('peminjamanbuku') }}">Peminjaman</a>
            </li>
            <li class="breadcrumb-item active">{{ $judul }}</li>
        </ol>

        <div class="card mb-4 border-1 border-primary">
            <div class="card-body">
                <form action="{{ route('orderbuku.createorderbuku') }}" method="POST">
                    @csrf

                    {{-- Tanggal Pengembalian --}}
                    <div class="row mb-3">
                        <label class="col-xl-2 col-form-label fw-bold">
                            Tanggal Pengembalian <sup class="text-danger">*</sup>
                        </label>

                        <div class="col-xl-10">
                            <input type="date" name="tanggal_pengembalian"
                                class="form-control @error('tanggal_pengembalian') is-invalid @enderror"
                                value="{{ old('tanggal_pengembalian') }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                required>

                            @error('tanggal_pengembalian')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- penulis --}}
                    <div class="row mb-3">
                        <label for="anggota" class="col-xl-2 col-form-label fw-bold">
                            Peminjam <sup class="text-danger">*</sup>
                        </label>

                        <div class="col-xl-10">
                            <select name="anggota" class="form-select form-select-2 @error('anggota') is-invalid @enderror"
                                style="width: 100%" id="anggota">

                                <option value="">Pilih Nama Peminjam</option>

                                @foreach ($anggota as $row)
                                    <option value="{{ $row->id }}" @if (old('anggota') == $row->id) selected @endif>
                                        {{ ucwords($row->name) }} |
                                        @if ($row->type == 2)
                                            Staff
                                        @elseif ($row->type == 3)
                                            Mahasiswa
                                        @else
                                            Dosen Luar
                                        @endif
                                        | {{ ucwords($row->identifier) }}
                                    </option>
                                @endforeach
                            </select>

                            @error('anggota')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <hr>

                    {{-- Daftar Buku --}}
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">DAFTAR BUKU</h5>

                        <button type="button" class="btn btn-primary btn-sm" id="tambah-buku">
                            <i class="fa fa-plus me-1"></i> Tambah Buku
                        </button>
                    </div>

                    <div id="daftar-buku">

                        @php
                            $oldBuku = old('buku', ['']);
                            $oldJumlah = old('jumlah_buku', [1]);
                        @endphp

                        @foreach ($oldBuku as $index => $buku)
                            <div class="row mb-3 item-buku">
                                <div class="col-xl-7">
                                    <label class="form-label fw-bold">
                                        Buku <sup class="text-danger">*</sup>
                                    </label>

                                    <select name="buku[]" class="form-select form-select-2" style="width: 100%" required>
                                        <option value="">Pilih Buku</option>

                                        @foreach (\App\Models\Buku::orderBy('id', 'DESC')->get() as $row)
                                            <option value="{{ $row->id }}" {{ $buku == $row->id ? 'selected' : '' }}>
                                                {{ ucwords($row->title) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-xl-3">
                                    <label class="form-label fw-bold">Jumlah Buku</label>

                                    <input type="number" name="jumlah_buku[]" class="form-control" min="1"
                                        value="{{ $oldJumlah[$index] ?? 1 }}" required>
                                </div>

                                <div class="col-xl-2 d-flex align-items-end">
                                    <button type="button" class="btn btn-danger btn-hapus-buku w-100"
                                        {{ count($oldBuku) == 1 ? 'disabled' : '' }}>
                                        <i class="fa fa-trash"></i> Hapus
                                    </button>
                                </div>
                            </div>
                        @endforeach

                    </div>

                    @error('buku')
                        <div class="text-danger mb-2">{{ $message }}</div>
                    @enderror

                    @error('jumlah_buku')
                        <div class="text-danger mb-2">{{ $message }}</div>
                    @enderror

                    <div class="d-flex justify-content-end mt-4">
                        <button type="submit" class="btn btn-success" id="btn-submit-order">
                            <i class="fa fa-send me-1"></i> Simpan Peminjaman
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
            function updateTombolHapus() {
                let total = $('.item-buku').length;

                $('.btn-hapus-buku').prop('disabled', total <= 1);
            }

            $('#tambah-buku').on('click', function() {
                let html = `
                <div class="row mb-3 item-buku">
                    <div class="col-xl-7">
                        <label class="form-label fw-bold">
                            Buku <sup class="text-danger">*</sup>
                        </label>

                        <select name="buku[]" class="form-select form-select-2"
                            style="width: 100%" required>
                            <option value="">Pilih Buku</option>
                            @foreach (\App\Models\Buku::orderBy('id', 'DESC')->get() as $row)
                                <option value="{{ $row->id }}">
                                    {{ addslashes(ucwords($row->title)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-xl-3">
                        <label class="form-label fw-bold">Jumlah Buku</label>
                        <input type="number" name="jumlah_buku[]"
                            class="form-control" min="1" value="1" required>
                    </div>

                    <div class="col-xl-2 d-flex align-items-end">
                        <button type="button"
                            class="btn btn-danger btn-hapus-buku w-100">
                            <i class="fa fa-trash"></i> Hapus
                        </button>
                    </div>
                </div>
            `;

                $('#daftar-buku').append(html);

                $(".form-select-2").select2({
                    theme: "bootstrap-5",
                    // selectionCssClass: "select2--small",
                    // dropdownCssClass: "select2--small",
                });
                updateTombolHapus();
            });

            $(document).on('click', '.btn-hapus-buku', function() {
                $(this).closest('.item-buku').remove();
                updateTombolHapus();
            });

            updateTombolHapus();

            $('form').on('submit', function() {
                $('#btn-submit-order')
                    .prop('disabled', true)
                    .html('<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...');
            });

        });
    </script>
@endpush
