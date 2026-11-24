@extends('templates.dashboard.main')

@section('contents')
    <div class="container-fluid">
        <h1 class="mt-4">Detail Peminjaman Buku</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('peminjamanbuku') }}">Peminjaman Buku</a></li>
            <li class="breadcrumb-item active">Detail Peminjaman Buku</li>
        </ol>
        <div class="mb-2">
            <div class="col-6">
                <table class="table m-0">
                    <tbody>
                        <tr>
                            <td style="text-align: left;">
                                {{ $peminjammanbuku->no_identitas == 'Dosen' ? 'NIDN' : 'NIM' }}
                            </td>
                            <td width="10" style="text-align: right;">:</td>
                            <td style="text-align: left;">{{ $peminjammanbuku->no_identitas }}</td>
                        </tr>
                        <tr>
                            <td style="text-align: left;">Nama</td>
                            <td width="10" style="text-align: right;">:</td>
                            <td style="text-align: left;">{{ $peminjammanbuku->nama_peminjam }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card mb-4 border-1 border-primary">
            <div class="card-body">
                <div class="row">
                    <div class="col-xl-4 mb-3">
                        <label for="min" class="form-label fw-600">Min Tanggal Pinjam</label>
                        <input type="date" name="min" class="form-control" id="min">
                    </div>
                    <div class="col-xl-4 mb-3">
                        <label for="max" class="form-label fw-600">Max Tanggal Pinjam</label>
                        <input type="date" name="max" class="form-control" id="max">
                    </div>
                    <div class="col-xl-4 mb-3">
                        <label for="status" class="form-label fw-600">Status</label>
                        <select class="form-select form-select-2" name="status" id="status" style="width: 100%">
                            <option>Pilih Status</option>
                            <option value="1">Dipinjam</option>
                            <option value="2">Dikembalikan</option>
                            <option value="0">Dibatalkan</option>
                        </select>
                    </div>
                </div>
                <table class="table not-va" id="datatabledetailpeminjamanbuku" style="width: 100%;">
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Judul Buku</th>
                            <th scope="col" width="120">Tanggal Pinjam</th>
                            <th scope="col" width="120">Tanggal Kembali</th>
                            <th scope="col" width="210">Tanggal Pengembalian Buku</th>
                            <th scope="col">Status</th>
                            <th scope="col">Denda</th>
                            <th scope="col" width="120">Total Bayar</th>
                            <th scope="col" width="120">Terlambat</th>
                            <th scope="col"></th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('myscripts')
    <script>
        $(document).ready(function() {
            var no_identitas = "{{ $peminjammanbuku->no_identitas }}";

            var datatabledetailpeminjamanbuku = $("#datatabledetailpeminjamanbuku").DataTable({
                processing: true,
                ajax: {
                    url: "{{ route('peminjamanbuku.datatabledetailpeminjamanbuku') }}",
                    type: "POST",
                    dataType: "json",
                    data: function(d) {
                        d.no_identitas = no_identitas;
                        d.min = $("#min").val();
                        d.max = $("#max").val();
                        d.status = $("#status").val();
                    }
                },
                columns: [{
                        data: "no",
                        className: "text-center"
                    },
                    {
                        data: "judul_buku"
                    },
                    {
                        data: "tanggal_pinjam",
                        className: "text-center"
                    },
                    {
                        data: "tanggal_kembali",
                        className: "text-center"
                    },
                    {
                        data: "tanggal_pengembalian_buku",
                        className: "text-center"
                    },
                    {
                        data: "status",
                        className: "text-center"
                    },
                    {
                        data: "denda",
                        className: "text-center"
                    },
                    {
                        data: "total_bayar",
                        className: "text-center"
                    },
                    {
                        data: "terlambat",
                        className: "text-center"
                    },
                    {
                        data: "aksi"
                    },
                ],
                dom: "lBfrtip",
                buttons: [{
                    extend: "excel",
                    text: "Export Excel",
                    filename: "peminjaman",
                    className: 'btn btn-success',
                    exportOptions: {
                        modifier: {
                            search: "none",
                        },
                    },
                }, ],
                scrollX: true,
            });

            $("#min, #max, #status").change(function() {
                datatabledetailpeminjamanbuku.ajax.reload();
            });
        })

        function pengembalianbuku(id) {
            Swal.fire({
                title: 'Anda yakin ingin mengembalikan buku?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#198754',
                cancelButtonColor: '#dc3545',
                confirmButtonText: 'Ya, kembalikan!',
                cancelButtonText: 'Tidak, batal!'
            }).then((result) => {
                if (result.isConfirmed) {
                    const formdata = new FormData()
                    formdata.append('id', id)

                    $.ajax({
                        url: "{{ route('peminjamanbuku.confirmpengembalianbuku') }}",
                        type: "POST",
                        data: formdata,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.status === 200) {
                                Swal.fire({
                                    text: response.message,
                                    icon: "success"
                                });
                                $("#datatabledetailpeminjamanbuku").DataTable().ajax.reload()
                            } else {
                                Swal.fire({
                                    text: response.message,
                                    icon: "error"
                                });
                            }
                        },
                    });
                }
            })
        }

        function perpanjangpengembalianbuku(id) {
            Swal.fire({
                title: 'Anda yakin ingin perpanjang pengembalian buku?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#198754',
                cancelButtonColor: '#dc3545',
                confirmButtonText: 'Ya, perpanjang!',
                cancelButtonText: 'Tidak, batal!'
            }).then((result) => {
                if (result.isConfirmed) {
                    const formdata = new FormData()
                    formdata.append('id', id)

                    $.ajax({
                        url: "{{ route('peminjamanbuku.confirmperpanjangpengembalianbuku') }}",
                        type: "POST",
                        data: formdata,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.status === 200) {
                                Swal.fire({
                                    text: response.message,
                                    icon: "success"
                                });
                                $("#datatabledetailpeminjamanbuku").DataTable().ajax.reload()
                            } else {
                                Swal.fire({
                                    text: response.message,
                                    icon: "error"
                                });
                            }
                        },
                    });
                }
            })
        }

        function batalkanpeminjamanbuku(id) {
            Swal.fire({
                title: 'Anda yakin ingin membatalkan peminjaman buku ini?',
                text: "Anda tidak akan dapat mengembalikan ini!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#198754',
                cancelButtonColor: '#dc3545',
                confirmButtonText: 'Ya, batalkan!',
                cancelButtonText: 'Tidak, batal!'
            }).then((result) => {
                if (result.isConfirmed) {
                    const formdata = new FormData()
                    formdata.append('id', id)

                    $.ajax({
                        url: "{{ route('peminjamanbuku.destroy') }}",
                        type: "POST",
                        data: formdata,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.status === 200) {
                                Swal.fire({
                                    text: response.message,
                                    icon: "success"
                                });

                                $("#datatabledetailpeminjamanbuku").DataTable().ajax.reload()
                            } else {
                                Swal.fire({
                                    text: response.message,
                                    icon: "error"
                                });
                            }
                        },
                    });
                }
            })
        }
    </script>
@endpush
