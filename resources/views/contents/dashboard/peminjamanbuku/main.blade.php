@extends('templates.dashboard.main')

@section('contents')
    <div class="container-fluid">
        <h1 class="mt-4">Peminjaman Buku</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Peminjaman Buku</li>
        </ol>
        <div class="mb-2">
            <a href="{{ route('peminjamanbuku.tambahpeminjamanbuku') }}" class="btn btn-primary">
                <i class="fa fa-plus me-1"></i>
                Pinjam
            </a>
        </div>
        <div class="card mb-4 border-1 border-primary">
            <div class="card-body">
                <table class="table" id="datatablepeminjamanbuku" style="width: 100%">
                    <thead>
                        <tr>
                            <th scope="col"></th>
                            <th scope="col">TANGGAL PINJAM</th>
                            <th scope="col">NAMA</th>
                            <th scope="col">NO IDENTITAS</th>
                            <th scope="col">JUDUL BUKU</th>
                            <th scope="col">JENIS</th>
                            <th scope="col">TANGGAL PENGEMBALIAN</th>
                            <th scope="col">STATUS</th>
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
            var datatablepeminjamanbuku = $("#datatablepeminjamanbuku").DataTable({
                processing: true,
                ajax: {
                    url: "{{ route('peminjamanbuku.datatablepeminjamanbuku') }}",
                    type: "POST",
                    // dataSrc: "",
                    dataType: "json",
                },
                columns: [{
                        data: "aksi"
                    },
                    {
                        data: "tanggal_pinjam",
                    },
                    {
                        data: "nama",
                    },
                    {
                        data: "no_identitas",
                    },
                    {
                        data: "judul_buku",
                    },
                    {
                        data: "jenis",
                    },
                    {
                        data: "tanggal_pengembalian",
                    },
                    {
                        data: "status",
                    },
                ],
                scrollX: true,
            });
        });
    </script>
@endpush
