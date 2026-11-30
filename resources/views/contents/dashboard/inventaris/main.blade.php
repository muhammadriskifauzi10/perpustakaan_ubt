@extends('templates.dashboard.main')

@section('contents')
    <div class="container-fluid">
        <h1 class="mt-4">{{ $judul }}</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">{{ $judul }}</li>
        </ol>
        <div class="card mb-4 border-0" style="background-color: rgb(255 227 248)">
            <div class="card-body">
                <div class="row justify-content-center">
                    {{-- buku --}}
                    <div class="col-xl-6 mb-3">
                        <label for="buku" class="form-label fw-bold">Buku</label>
                        <select class="form-select form-select-2" name="buku" id="buku" style="width: 100%;">
                            <option value="">Filter Buku</option>
                            @foreach (\App\Models\Buku::all() as $row)
                                <option value="{{ $row->id }}">{{ $row->title }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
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
        var table
        $(document).ready(function() {
            table = $("#datatableinventarisbuku").DataTable({
                processing: true,
                ajax: {
                    url: "{{ route('inventaris.datatabledaftarbuku') }}",
                    type: "POST",
                    // dataSrc: "",
                    dataType: "json",
                    data: function(d) {
                        d.buku = $("#buku").val();
                    },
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

            $("#buku").change(function() {
                table.ajax.reload();
            });
        });
    </script>
@endpush
