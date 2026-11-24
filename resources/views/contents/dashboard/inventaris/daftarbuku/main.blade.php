@extends('templates.dashboard.main')

@section('contents')
    <div class="container-fluid">
        <h1 class="mt-4">Daftar Buku Inventaris</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Daftar Buku Inventaris</li>
        </ol>

        <div class="mb-2 d-flex align-items-center justify-content-end">
            <button type="button" class="btn btn-primary" onclick="openModalCetakLabel()">
                <i class="fa fa-barcode me-1"></i>
                Cetak Label
            </button>
        </div>
        <div class="card mb-4 border-1 border-primary">
            <div class="card-body">
                <table class="table" id="datatabledaftarbukuinventaris" style="width: 100%">
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">No Inventaris</th>
                            <th scope="col">ISBN</th>
                            <th scope="col">Kode Buku</th>
                            <th scope="col">Judul</th>
                            <th scope="col">Kategori</th>
                            <th scope="col">Penulis</th>
                            <th scope="col">Tahun Terbit</th>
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
            var datatabledaftarbukuinventaris = $("#datatabledaftarbukuinventaris").DataTable({
                processing: true,
                ajax: {
                    url: "{{ route('inventaris.daftarbuku.datatabledaftarbuku') }}",
                    type: "POST",
                    // dataSrc: "",
                    dataType: "json",
                },
                columns: [{
                        data: "no"
                    },
                    {
                        data: "no_inventaris",
                    },
                    {
                        data: "isbn",
                    },
                    {
                        data: "kode_buku",
                    },
                    {
                        data: "judul",
                    },
                    {
                        data: "kategori",
                    },
                    {
                        data: "penulis",
                    },
                    {
                        data: "tahun_terbit",
                    },
                ],
                dom: "lBfrtip",
                buttons: [{
                    extend: "excel",
                    text: "Export Excel",
                    filename: "daftar_buku_inventaris",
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

        // cetak label
        function openModalCetakLabel() {
            $.ajax({
                url: "{{ route('inventaris.daftarbuku.getmodalcetaklabel') }}",
                type: "POST",
                // data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $("#universalModalContent").empty();
                    $("#universalModalContent").addClass("modal-dialog-centered");
                    $("#universalModalContent").append(`
                            <div class="modal-content">
                                <div class="modal-body">
                                    <div class="loading">
                                        <span class="dots pulse1"></span>
                                        <span class="dots pulse2"></span>
                                        <span class="dots pulse3"></span>
                                    </div>
                                </div>
                            </div>
                            `);
                    $("#universalModal").modal("show");
                },
                success: function(response) {
                    if (response.status === 200) {
                        setTimeout(function() {
                            $("#universalModalContent").html(response.dataHTML.trim());

                            $(".form-select-2").select2({
                                dropdownParent: $("#universalModal"),
                                theme: "bootstrap-5",
                                // selectionCssClass: "select2--small",
                                // dropdownCssClass: "select2--small",
                            });
                        }, 1000);
                    } else {
                        Swal.fire({
                            text: response.message,
                            icon: "error"
                        });
                    }
                },
            });
        }

        // function hapusbuku(id) {
        //     Swal.fire({
        //         title: 'Anda yakin ingin menghapus buku?',
        //         text: "Anda tidak akan dapat mengembalikan ini!",
        //         icon: 'warning',
        //         showCancelButton: true,
        //         confirmButtonColor: '#198754',
        //         cancelButtonColor: '#dc3545',
        //         confirmButtonText: 'Ya, hapus!',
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
        //                         $("#datatabledaftarbuku").DataTable().ajax.reload()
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
