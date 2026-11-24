@extends('templates.dashboard.main')

@section('contents')
    <div class="container-fluid">
        <h1 class="mt-4">Pengguna</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Pengguna</li>
        </ol>
        <div class="mb-2">
            <a href="{{ route('pengguna.tambahpengguna') }}" type="button" class="btn btn-primary">
                <i class="fa fa-plus me-1"></i>
                Pengguna
            </a>
        </div>
        <div class="card mb-4 border-1 border-primary">
            <div class="card-body">
                <table class="table" id="datatablepengguna" style="width: 100%">
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Role</th>
                            <th scope="col">Nama Pengguna</th>
                            <th scope="col">Status</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('myscripts')
    <script>
        var tablePengguna
        $(document).ready(function() {
            tablePengguna = $("#datatablepengguna").DataTable({
                processing: true,
                ajax: {
                    url: "{{ route('pengguna.datatablepengguna') }}",
                    type: "POST",
                    // dataSrc: ""
                    dataType: "json"
                },
                columns: [{
                        data: "nomor",
                    },
                    {
                        data: "role",
                    },
                    {
                        data: "nama_pengguna",
                    },
                    {
                        data: "status",
                    },
                ],
                // "order": [
                //     [1, 'asc']
                // ],
                // scrollY: "700px",
                scrollX: true,
                // scrollCollapse: true,
                // paging:         false,
                // fixedColumns: {
                //     left: 3,
                // }
            });
        });
    </script>
@endpush
