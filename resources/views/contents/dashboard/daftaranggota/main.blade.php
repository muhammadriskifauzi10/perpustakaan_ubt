@extends('templates.dashboard.main')

@section('contents')
    <div class="container-fluid">
        <h1 class="mt-4">Daftar Anggota</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Daftar Anggota</li>
        </ol>
        <div class="mb-2">
            <a href="{{ route('daftaranggota.tambahdaftaranggota') }}" class="btn btn-primary">
                <i class="fa fa-plus me-1"></i>
                Daftar anggota
            </a>
        </div>
        <div class="card mb-4 border-1 border-primary">
            <div class="card-body">
                <table class="table" id="datatabledaftaranggota" style="width: 100%">
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Jenis Anggota</th>
                            <th scope="col">Nama</th>
                            <th scope="col">NIDN/NIM</th>
                            <th scope="col">Tempat Lahir</th>
                            <th scope="col">Alamat</th>
                            <th scope="col">No HP</th>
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
            var datatabledaftaranggota = $("#datatabledaftaranggota").DataTable({
                processing: true,
                ajax: {
                    url: "{{ route('daftaranggota.datatabledaftaranggota') }}",
                    type: "POST",
                    // dataSrc: "",
                    dataType: "json",
                },
                columns: [{
                        data: "no"
                    },
                    {
                        data: "jenis_anggota",
                    },
                    {
                        data: "nama",
                    },
                    {
                        data: "no_identitas",
                    },
                    {
                        data: "tempat_lahir",
                    },
                    {
                        data: "alamat",
                    },
                    {
                        data: "no_hp",
                    },
                    {
                        data: "aksi",
                    },
                ],
                dom: "lBfrtip",
                buttons: [{
                    extend: "excel",
                    text: "Export Excel",
                    filename: "daftar_anggota",
                    className: 'btn btn-success',
                    exportOptions: {
                        modifier: {
                            search: "none",
                        },
                    },
                }, ],
                scrollX: true,
            });
        });
    </script>
@endpush
