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
                    {{-- jenis buku --}}
                    <div class="col-xl-2 mb-3">
                        <label for="jenis_buku" class="form-label fw-bold">Jenis Buku</label>
                        <select class="form-select form-select-2" name="jenis_buku" id="jenis_buku" style="width: 100%;">
                            <option value="">Filter Jenis Buku</option>
                            <option value="Fiksi">Fiksi</option>
                            <option value="Non Fiksi">Non Fiksi</option>
                        </select>
                    </div>
                    {{-- kategori --}}
                    <div class="col-xl-2 mb-3">
                        <label for="kategori" class="form-label fw-bold">Kategori Buku</label>
                        <select class="form-select form-select-2" name="kategori" id="kategori" style="width: 100%;">
                            <option value="">Filter Kategori Buku</option>
                            @foreach (\App\Models\Kategoribuku::all() as $row)
                                <option value="{{ $row->id }}">{{ $row->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    {{-- penulis --}}
                    <div class="col-xl-2 mb-3">
                        <label for="penulis" class="form-label fw-bold">Penulis Buku</label>
                        <select class="form-select form-select-2" name="penulis" id="penulis" style="width: 100%;">
                            <option value="">Filter Penulis Buku</option>
                            @foreach (\App\Models\Penulis::all() as $row)
                                <option value="{{ $row->id }}">{{ $row->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    {{-- penerbit --}}
                    <div class="col-xl-2 mb-3">
                        <label for="penerbit" class="form-label fw-bold">Penerbit Buku</label>
                        <select class="form-select form-select-2" name="penerbit" id="penerbit" style="width: 100%;">
                            <option value="">Filter Penerbit Buku</option>
                            @foreach (\App\Models\Penerbit::all() as $row)
                                <option value="{{ $row->id }}">{{ $row->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>
        <div class="mb-4">
            <a href="{{ route('daftarbuku.tambah') }}" class="btn btn-dark">
                <i class="fa fa-plus me-1"></i>
                Buku
            </a>
        </div>
        <div class="card mb-4 border-1 border-dark">
            <div class="card-body">
                <table class="table" id="datatabledaftarbuku" style="width: 100%">
                    <thead>
                        <tr>
                            <th scope="col"></th>
                            <th scope="col">JUDUL</th>
                            <th scope="col">JENIS</th>
                            <th scope="col">KATEGORI</th>
                            <th scope="col">PENULIS</th>
                            <th scope="col">PENERBIT</th>
                            <th scope="col">TAHUN TERBIT</th>
                            <th scope="col">JUMLAH BUKU</th>
                            <th scope="col">BUKU DIPINJAM</th>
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
            table = $("#datatabledaftarbuku").DataTable({
                processing: true,
                ajax: {
                    url: "{{ route('daftarbuku.datatabledaftarbuku') }}",
                    type: "POST",
                    // dataSrc: "",
                    dataType: "json",
                    data: function(d) {
                        d.jenis_buku = $("#jenis_buku").val();
                        d.kategori = $("#kategori").val();
                        d.penulis = $("#penulis").val();
                        d.penerbit = $("#penerbit").val();
                    },
                },
                columns: [{
                        data: "aksi",
                    },
                    {
                        data: "judul",
                        className: "text-left"
                    },
                    {
                        data: "jenis_buku",
                    },
                    {
                        data: "kategori",
                    },
                    {
                        data: "penulis",
                    },
                    {
                        data: "penerbit",
                    },
                    {
                        data: "tahun_terbit",
                    },
                    {
                        data: "jumlah_buku",
                    },
                    {
                        data: "buku_dipinjam",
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

            $("#jenis_buku, #kategori, #penulis, #penerbit").change(function() {
                table.ajax.reload();
            });
        });
        // function hapusbuku(id) {
        //     Swal.fire({
        //         title: 'Anda yakin ingin hapus buku ini?',
        //         text: "Anda tidak akan dapat mengembalikan ini!",
        //         icon: 'warning',
        //         showCancelButton: true,
        //         confirmButtonColor: '#198754',
        //         cancelButtonColor: '#dc3545',
        //         confirmButtonText: 'Ya, yakin!',
        //         cancelButtonText: 'Tidak, batal!'
        //     }).then((result) => {
        //         if (result.isConfirmed) {
        //             const formdata = new FormData()
        //             formdata.append('id', id)

        //             $.ajax({
        //                 url: "{{ route('daftarbuku.destroy') }}",
        //                 type: "POST",
        //                 data: formdata,
        //                 processData: false,
        //                 contentType: false,
        //                 success: function(response) {
        //                     if (response.status === 200) {
        //                         Swal.fire({
        //                             text: response.message,
        //                             icon: "success"
        //                         });

        //                         setTimeout(function() {
        //                             location.reload()
        //                         }, 800)
        //                     } else {
        //                         Swal.fire({
        //                             text: response.message,
        //                             icon: "error"
        //                         });
        //                     }
        //                 },
        //             });
        //         }
        //     })
        // }
    </script>
@endpush
