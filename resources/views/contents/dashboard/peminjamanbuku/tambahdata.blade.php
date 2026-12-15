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

        <div class="card mb-4 border-1 border-dark">
            <div class="card-body">

                <form id="form-order-buku" action="{{ route('peminjamanbuku.create') }}" method="POST">
                    @csrf

                    {{-- Tanggal Pengembalian --}}
                    <div class="row mb-3">
                        <label class="col-xl-2 col-form-label fw-bold">
                            Tanggal Pengembalian <sup class="text-danger">*</sup>
                        </label>

                        <div class="col-xl-10">
                            <input type="date" name="tanggal_pengembalian" id="tanggal_pengembalian" class="form-control"
                                min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                        </div>
                    </div>

                    {{-- Peminjam --}}
                    <div class="row mb-3">
                        <label for="user" class="col-xl-2 col-form-label fw-bold">
                            Peminjam <sup class="text-danger">*</sup>
                        </label>

                        <div class="col-xl-10">
                            <select name="user" class="form-select form-select-2" style="width: 100%" id="user">
                                <option value="">Pilih Nama Peminjam</option>

                                @foreach ($user as $row)
                                    <option value="{{ $row['identifier'] }}">
                                        {{ ucwords($row['name']) }} |
                                        @if ($row['type'] == 1)
                                            Dosen
                                        @elseif ($row['type'] == 2)
                                            Staff
                                        @elseif ($row['type'] == 3)
                                            Mahasiswa
                                        @endif
                                        {{ $row['identifier'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <hr>

                    {{-- Daftar Buku --}}
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">DAFTAR BUKU</h5>

                        <button type="button" class="btn btn-dark btn-sm" id="tambah-buku">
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

                                    <select name="buku[]" class="form-select form-select-2 select-buku"
                                        style="width: 100%">

                                        <option value="">Pilih Buku</option>

                                        @foreach (\App\Models\Buku::orderBy('id', 'DESC')->get() as $row)
                                            <option value="{{ $row->id }}" {{ $buku == $row->id ? 'selected' : '' }}>
                                                {{ ucwords($row->title) }} | Jumlah tersedia: {{ $row->jumlah_buku }}
                                            </option>
                                        @endforeach

                                    </select>
                                </div>

                                <div class="col-xl-3">
                                    <label class="form-label fw-bold">Jumlah Buku</label>

                                    <input type="number" name="jumlah_buku[]" class="form-control" min="1"
                                        value="{{ $oldJumlah[$index] ?? 1 }}">
                                </div>

                                <div class="col-xl-2 d-flex align-items-end">
                                    <button type="button" class="btn btn-danger btn-hapus-buku w-100">
                                        <i class="fa fa-trash"></i> Hapus
                                    </button>
                                </div>

                            </div>
                        @endforeach

                    </div>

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

            // Inisialisasi Select2
            $('.form-select-2').select2({
                theme: 'bootstrap-5',
                width: '100%'
            });

            // Update tombol hapus
            function updateTombolHapus() {
                let total = $('.item-buku').length;

                $('.btn-hapus-buku').prop('disabled', total <= 1);
            }

            // Tambah buku
            $('#tambah-buku').on('click', function() {

                let html = `
                    <div class="row mb-3 item-buku">

                        <div class="col-xl-7">
                            <label class="form-label fw-bold">
                                Buku <sup class="text-danger">*</sup>
                            </label>

                            <select name="buku[]" class="form-select form-select-2 select-buku"
                                style="width: 100%">

                                <option value="">Pilih Buku</option>

                                @foreach (\App\Models\Buku::orderBy('id', 'DESC')->get() as $row)
                                    <option value="{{ $row->id }}">
                                        {{ addslashes($row->title) }} | Jumlah tersedia: {{ $row->jumlah_buku }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div class="col-xl-3">
                            <label class="form-label fw-bold">Jumlah Buku</label>

                            <input type="number"
                                name="jumlah_buku[]"
                                class="form-control"
                                min="1"
                                value="1">
                        </div>

                        <div class="col-xl-2 d-flex align-items-end">
                            <button type="button" class="btn btn-danger btn-hapus-buku w-100">
                                <i class="fa fa-trash"></i> Hapus
                            </button>
                        </div>

                    </div>
                `;

                $('#daftar-buku').append(html);

                $('#daftar-buku .item-buku:last .form-select-2').select2({
                    theme: 'bootstrap-5',
                    width: '100%'
                });

                updateTombolHapus();
            });

            // Hapus buku
            $(document).on('click', '.btn-hapus-buku', function() {

                $(this).closest('.item-buku').remove();

                updateTombolHapus();
            });

            updateTombolHapus();

            // Submit AJAX
            $('#form-order-buku').on('submit', function(e) {

                e.preventDefault();

                let form = this;

                let tanggal = $('#tanggal_pengembalian').val();
                let user = $('#user').val();
                let daftarBuku = $('.item-buku');

                // Ambil tanggal hari ini
                let hariIni = new Date();
                hariIni.setHours(0, 0, 0, 0);

                let tanggalInput = new Date(tanggal + 'T00:00:00');

                // Validasi tanggal
                if (!tanggal) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Perhatian!',
                        text: 'Tanggal pengembalian wajib diisi'
                    });

                    return;
                }

                if (tanggalInput <= hariIni) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Tanggal Tidak Valid!',
                        text: 'Tanggal pengembalian harus lebih dari tanggal hari ini'
                    });

                    return;
                }

                // Validasi peminjam
                if (!user) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Perhatian!',
                        text: 'Silakan pilih nama peminjam terlebih dahulu'
                    });

                    return;
                }

                // Validasi minimal 1 buku
                if (daftarBuku.length < 1) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Perhatian!',
                        text: 'Minimal harus memasukkan 1 buku'
                    });

                    return;
                }

                // Validasi setiap buku
                let valid = true;
                let pesan = '';

                daftarBuku.each(function(index) {

                    let buku = $(this).find('select[name="buku[]"]').val();
                    let jumlah = $(this).find('input[name="jumlah_buku[]"]').val();

                    if (!buku) {
                        valid = false;
                        pesan = 'Silakan pilih buku pada baris ke-' + (index + 1);
                        return false;
                    }

                    if (!jumlah || parseInt(jumlah) < 1 || !Number.isInteger(Number(jumlah))) {
                        valid = false;
                        pesan = 'Jumlah buku pada baris ke-' + (index + 1) + ' minimal 1.';
                        return false;
                    }

                });

                if (!valid) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Data Belum Lengkap!',
                        text: pesan
                    });

                    return;
                }

                // Konfirmasi penyimpanan
                Swal.fire({
                    title: 'Simpan Peminjaman?',
                    text: 'Pastikan data peminjaman buku sudah benar',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#198754',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Simpan!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {

                        let tombol = $('#btn-submit-order');

                        tombol.prop('disabled', true).html(
                            '<div class="spinner-border text-light" role="status"><span class="visually-hidden">Loading...</span></div>'
                        );

                        $.ajax({
                            url: $(form).attr('action'),
                            type: 'POST',
                            data: new FormData(form),
                            processData: false,
                            contentType: false,
                            dataType: 'json',
                            success: function(response) {
                                if (response.status == 200) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Berhasil!',
                                        text: response.message,
                                        confirmButtonText: 'OK'
                                    }).then(() => {
                                        location.reload();
                                    });

                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Gagal!',
                                        text: response.message
                                    });
                                }
                            },
                            complete: function() {
                                tombol.prop('disabled', false).html(
                                    '<i class="fa fa-send me-1"></i> Simpan Peminjaman'
                                );
                            },
                            error: function() {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal!',
                                    text: 'Terjadi kesalahan saat menyimpan pengajuan.'
                                });
                            },
                        });
                    }
                });
            });
        });
    </script>
@endpush
