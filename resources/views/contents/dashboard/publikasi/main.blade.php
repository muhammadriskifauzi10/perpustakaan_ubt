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
                    {{-- jenis publikasi --}}
                    <div class="col-xl-2 mb-3">
                        <label for="jenis_publikasi" class="form-label fw-bold">Jenis Publikasi</label>
                        <select class="form-select form-select-2" name="jenis_publikasi" id="jenis_publikasi"
                            style="width: 100%;">
                            <option value="">Filter Jenis Publikasi</option>
                            <option value="EBook">Ebook</option>
                            <option value="Jurnal">Jurnal</option>
                            <option value="Prosiding">Prosiding</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
        <div class="mb-4">
            <a href="{{ route('daftarkatalogpublikasi.tambah') }}" class="btn btn-dark">
                <i class="fa fa-plus me-1"></i>
                Publikasi
            </a>
        </div>
        <div class="card mb-4 border-1 border-dark">
            <div class="card-body">
                <table class="table" id="datatabledaftarkatalogpublikasi" style="width: 100%">
                    <thead>
                        <tr>
                            <th scope="col"></th>
                            <th scope="col">JUDUL</th>
                            <th scope="col">JENIS PUBLIKASI</th>
                            <th scope="col">DESKRIPSI</th>
                            <th scope="col">LINK</th>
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
            table = $("#datatabledaftarkatalogpublikasi").DataTable({
                processing: true,
                ajax: {
                    url: "{{ route('daftarkatalogpublikasi.datatabledaftarkatalogpublikasi') }}",
                    type: "POST",
                    // dataSrc: "",
                    dataType: "json",
                    data: function(d) {
                        d.jenis_publikasi = $("#jenis_publikasi").val();
                    },
                },
                columns: [{
                        data: "aksi",
                    },
                    {
                        data: "title",
                        className: "text-left"
                    },
                    {
                        data: "jenis_publikasi",
                    },
                    {
                        data: "description",
                        className: "text-left"
                    },
                    {
                        data: "link",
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
                drawCallback: function() {
                    var tooltipTriggerList = [].slice.call(
                        document.querySelectorAll('[data-bs-toggle="tooltip"]')
                    );

                    tooltipTriggerList.map(function(tooltipTriggerEl) {
                        return new bootstrap.Tooltip(tooltipTriggerEl);
                    });
                },
            });

            $("#jenis_publikasi").change(function() {
                table.ajax.reload();
            });
        });
    </script>
@endpush
