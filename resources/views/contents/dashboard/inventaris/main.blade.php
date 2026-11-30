@extends('templates.dashboard.main')

@section('contents')
    <div class="container-fluid">
        <h1 class="mt-4">{{ $judul }}</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">{{ $judul }}</li>
        </ol>
        <div class="mb-2">
            <a href="{{ route('daftarbuku.tambah') }}" class="btn btn-primary">
                <i class="fa fa-plus me-1"></i>
                Buku
            </a>
        </div>
        <div class="card mb-4 border-1 border-primary">
            <div class="card-body">
                <table class="table" id="datatableinventarisbuku" style="width: 100%">
                    <thead>
                        <tr>
                            <th scope="col"></th>
                            <th scope="col">KODE INVENTARIS</th>
                            <th scope="col" width="100">TANGGAL ORDER</th>
                            <th scope="col" width="100">TANGGAL DITERIMA</th>
                            <th scope="col">JUDUL</th>
                            <th scope="col" width="100">KATEGORI</th>
                            <th scope="col" width="100">PENULIS</th>
                            <th scope="col" width="100">PENERBIT</th>
                            <th scope="col" width="100">TAHUN TERBIT</th>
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
            var datatableinventarisbuku = $("#datatableinventarisbuku").DataTable({
                processing: true,
                ajax: {
                    url: "{{ route('inventaris.datatabledaftarbuku') }}",
                    type: "POST",
                    // dataSrc: "",
                    dataType: "json",
                },
                columns: [{
                        data: "nomor",
                    },
                    {
                        data: "item_code",
                    },
                    {
                        data: "tanggal_order",
                    },
                    {
                        data: "tanggal_diterima",
                    },
                    {
                        data: "judul",
                    },
                    {
                        data: "kategori",
                        className: "text-center"
                    },
                    {
                        data: "penulis",
                        className: "text-center"
                    },
                    {
                        data: "penerbit",
                        className: "text-center"
                    },
                    {
                        data: "tahun_terbit",
                        className: "text-center"
                    },
                ],
                // dom: "lBfrtip",
                // buttons: [{
                //     extend: "excel",
                //     text: "Export Excel",
                //     filename: "daftar_buku",
                //     className: 'btn btn-success',
                //     exportOptions: {
                //         modifier: {
                //             search: "none",
                //         },
                //     },
                // }, ],
                scrollX: true,
            });
        });
    </script>
@endpush
