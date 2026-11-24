@extends('templates.dashboard.main')

@section('contents')
    <div class="container-fluid">
        <h1 class="mt-4">Role</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Role</li>
        </ol>
        <div class="mb-2">
            <button type="button" class="btn btn-primary" onclick="openModalTambahRole()">
                <i class="fa fa-plus me-1"></i>
                Buku
            </button>
        </div>
        <div class="card mb-4 border-1 border-primary">
            <div class="card-body">
                <table class="table" id="datatablerole" style="width: 100%">
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Nama Role</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('myscripts')
    <script>
        var tableRole
        $(document).ready(function() {
            tableRole = $("#datatablerole").DataTable({
                processing: true,
                ajax: {
                    url: "{{ route('role.datatablerole') }}",
                    type: "POST",
                    // dataSrc: ""
                    dataType: "json"
                },
                columns: [{
                        data: "nomor",
                    },
                    {
                        data: "nama_role",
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

        // role
        function openModalTambahRole() {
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

            setTimeout(function() {
                $("#universalModalContent").html(
                    `
                    <form class="modal-content" onsubmit="requestTambahRole(event)" autocomplete="off">
                        <input type="hidden" name="__token" value="` +
                    $("meta[name='csrf-token']").attr("content") +
                    `" id="token">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="universalModalLabel">Tambah Role</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div>
                                <label for="role" class="form-label fw-bold">Role</label>
                                <input type="text" class="form-control" placeholder="Masukkan nama role" id="role">
                                <div class="invalid-feedback" id="errorRole"></div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary w-100" id="btnRequest">
                                Simpan
                            </button>
                        </div>
                    </form>
                `
                );

                $("#role").focus()
            }, 1000);
        }

        function requestTambahRole(e) {
            e.preventDefault()

            if ($("#role").val() === "") {
                $("#role").addClass("is-invalid")
                $("#errorRole").text("Kolom ini wajib diisi")
            } else {
                $("#btnRequest").prop("disabled", true)

                $("#role").removeClass("is-invalid")
                $("#errorRole").text("")

                var formData = new FormData();
                formData.append("token", $("#token").val());
                formData.append("role", $("#role").val());

                $.ajax({
                    url: "{{ route('role.create') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.message == "success") {
                            Swal.fire({
                                title: "Berhasil",
                                text: "Role berhasil ditambahkan",
                                icon: "success"
                            })

                            $("#role").val("")
                            $("#role").removeClass("is-invalid")
                            $("#errorRole").text("")
                            setTimeout(function() {
                                location.reload()
                            }, 1000)
                        } else {
                            $("#role").addClass("is-invalid")
                            $("#errorRole").text("Nama kolom ini sudah terdaftar")

                            $("#btnRequest").prop("disabled", false)
                        }
                    },
                });
            }
        }
    </script>
@endpush
