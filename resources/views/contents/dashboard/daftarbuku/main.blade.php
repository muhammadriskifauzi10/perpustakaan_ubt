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
                <table class="table" id="datatabledaftarbuku" style="width: 100%">
                    <thead>
                        <tr>
                            <th scope="col"></th>
                            <th scope="col">JUDUL</th>
                            <th scope="col" width="100">KATEGORI</th>
                            <th scope="col" width="100">PENULIS</th>
                            <th scope="col" width="100">PENERBIT</th>
                            <th scope="col" width="100">TAHUN TERBIT</th>
                            <th scope="col" width="100">JUMLAH BUKU</th>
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
            var datatabledaftarbuku = $("#datatabledaftarbuku").DataTable({
                processing: true,
                ajax: {
                    url: "{{ route('daftarbuku.datatabledaftarbuku') }}",
                    type: "POST",
                    // dataSrc: "",
                    dataType: "json",
                },
                columns: [{
                        data: "aksi",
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
                    {
                        data: "jumlah_buku",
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
