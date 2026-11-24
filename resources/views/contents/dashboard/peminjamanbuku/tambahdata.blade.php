@extends('templates.dashboard.main')

@section('contents')
    <div class="container-fluid">
        <h1 class="mt-4">Tambah Peminjaman Buku</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('peminjamanbuku') }}">Peminjaman Buku</a></li>
            <li class="breadcrumb-item active">Tambah Peminjaman Buku</li>
        </ol>
        <div class="card mb-4 border-1 border-primary">
            <div class="card-body">
                <form action="{{ route('peminjamanbuku.create') }}" method="POST" autocomplete="off">
                    @csrf
                    {{-- jenis anggota --}}
                    <div class="row mb-3">
                        <label for="jenis_anggota" class="col-xl-2 col-form-label fw-bold">Jenis Anggota <sup
                                class="text-danger">*</sup></label>
                        <div class="col-xl-10">
                            <select name="jenis_anggota" class="form-select form-select-2" id="jenis_anggota"
                                onchange="jenisAnggota()">
                                <option selected>Jenis Anggota</option>
                                <option value="Dosen">
                                    Dosen</option>
                                <option value="Mahasiswa">
                                    Mahasiswa</option>
                            </select>
                            <span class="text-danger" id="jenis_anggota_error"></span>
                        </div>
                    </div>

                    {{-- daftar anggota --}}
                    <div class="row mb-3" id="daftar_anggota" style="display: none">
                        <label for="no_identitas" class="col-xl-2 col-form-label fw-bold" id="label_no_identitas">
                        </label>
                        <div class="col-xl-10">
                            <input type="text" name="no_identitas" class="form-control" id="no_identitas"
                                oninput="onnoidentitas()" />
                            <span class="text-danger" id="no_identitas_error"></span>
                        </div>
                    </div>

                    {{-- ISBN --}}
                    <div class="row mb-3">
                        <label for="isbn" class="col-xl-2 col-form-label fw-bold">ISBN <sup
                                class="text-danger">*</sup></label>
                        <div class="col-xl-10">
                            <div class="mb-2">
                                <button type="button" class="btn btn-primary" onclick="tambahpeminjamanbuku()"><i
                                        class="fa fa-plus me-1"></i>
                                    Tambah</button>
                            </div>
                            <input type="text" name="isbn" class="form-control"
                                placeholder="Masukkan ISBN / Scan bercode ISBN" id="isbn"
                                oninput="getdatabukufromisbn()" />
                            <span class="text-danger" id="isbn_error"></span>
                        </div>
                    </div>
                    {{-- data ISBN --}}
                    <div class="row justify-content-end" id="data-buku">
                    </div>

                    <div class="row justify-content-end">
                        <div class="col-xl-10 mb-3">
                            <div class="table-responsive">
                                <table class="table table-success m-0">
                                    <thead>
                                        <tr>
                                            <th>Judul Buku</th>
                                            <th>Kategori Buku</th>
                                            <th>Penulis</th>
                                            <th>Tahun Terbit</th>
                                            <th>Tanggal Pinjam</th>
                                            <th>Tanggal Kembali</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody id="data-peminjamanbuku">
                                        <tr>
                                            <td colspan="7" style="text-align: center;">Peminjaman Buku Masih Kosong</th>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('myscripts')
    <script>
        var peminjaman_detail = []

        $(document).ready(function() {
            $("#btn-submit").on("click", function() {
                $("#btn-submit").html(`
                    <div class="spinner-border text-light" role="status">
                        <span class="visually-hidden">Loading...</span>
                        </div>
                        `)
                setTimeout(function() {
                    $("#btn-submit").prop("disabled", true)
                }, 1);
            })
        })

        function jenisAnggota() {
            peminjaman_detail = [];

            loadData()

            const jenis_anggota = $("#jenis_anggota").val()

            if (jenis_anggota == "Dosen") {
                $("#daftar_anggota").show()

                $("#label_no_identitas").html(`
                NIDN
                <sup class="text-danger">*</sup>
                `)
                $("#no_identitas").attr('placeholder', 'Masukkan NIDN Dosen')
            } else if (jenis_anggota == "Mahasiswa") {
                $("#daftar_anggota").show()

                $("#label_no_identitas").html(`
                NIM
                <sup class="text-danger">*</sup>
                `)
                $("#no_identitas").attr('placeholder', 'Masukkan NIM Mahasiswa')
            } else {
                $("#daftar_anggota").hide()

                $("#no_identitas").removeClass("is-invalid")
                $("#no_identitas_error").text("")
            }
        }

        function onnoidentitas() {
            peminjaman_detail = [];

            loadData()
        }

        function getdatabukufromisbn() {
            const formdata = new FormData()
            formdata.append('isbn', $("#isbn").val())

            $.ajax({
                url: "{{ route('getdatabukufromisbn') }}",
                type: "POST",
                data: formdata,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status === 200) {
                        $("#isbn").removeClass("is-invalid")
                        $("#isbn").next().text("")
                        $("#data-buku").html(response.data['dataHTML'].trim())
                    } else {
                        $("#data-buku").empty()
                    }
                },
            });
        }

        function tambahpeminjamanbuku() {
            const formdata = new FormData()
            formdata.append('jenis_anggota', $("#jenis_anggota").val())
            formdata.append('no_identitas', $("#no_identitas").val())
            formdata.append('isbn', $("#isbn").val())

            $.ajax({
                url: "{{ route('getdatabukufromisbnpeminjamanbuku') }}",
                type: "POST",
                data: formdata,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status === 200) {
                        $("#no_identitas").removeClass("is-invalid")
                        $("#no_identitas_error").text("")

                        $("#isbn").val("")
                        $("#isbn").removeClass("is-invalid")
                        $("#isbn_error").text("")

                        Swal.fire({
                            text: response.message,
                            icon: "success"
                        });

                        // $("#data-buku").html(response.data['dataHTML'].trim())
                        $("#data-buku").empty()
                        peminjaman_detail.push(response.data['databuku']);
                        loadData()

                    } else if (response.status === 422) {
                        // jenis anggota
                        if (response.message.hasOwnProperty('jenis_anggota_error')) {
                            $("#jenis_anggota").addClass("is-invalid")
                            $("#jenis_anggota_error").text(response.message['jenis_anggota_error'])
                        } else {
                            $("#jenis_anggota").removeClass("is-invalid")
                            $("#jenis_anggota_error").text("")
                        }

                        // no identitas
                        if (response.message.hasOwnProperty('no_identitas_error')) {
                            $("#no_identitas").addClass("is-invalid")
                            $("#no_identitas_error").text(response.message['no_identitas_error'])
                        } else {
                            $("#no_identitas").removeClass("is-invalid")
                            $("#no_identitas_error").text("")
                        }

                        // isbn
                        if (response.message.hasOwnProperty('isbn_error')) {
                            $("#isbn").addClass("is-invalid")
                            $("#isbn_error").text(response.message['isbn_error'])
                        } else {
                            $("#isbn").removeClass("is-invalid")
                            $("#isbn_error").text("")
                        }
                    } else {
                        $("#no_identitas").removeClass("is-invalid")
                        $("#no_identitas_error").text("")
                    }
                },
            });
        }

        function batalkanpeminjamanbuku(id) {
            Swal.fire({
                title: 'Anda yakin ingin membatalkan peminjaman buku ini?',
                text: "Anda tidak akan dapat mengembalikan ini!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#198754',
                cancelButtonColor: '#dc3545',
                confirmButtonText: 'Ya, batalkan!',
                cancelButtonText: 'Tidak, batal!'
            }).then((result) => {
                if (result.isConfirmed) {
                    const formdata = new FormData()
                    formdata.append('id', id)

                    $.ajax({
                        url: "{{ route('peminjamanbuku.destroy') }}",
                        type: "POST",
                        data: formdata,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.status === 200) {
                                Swal.fire({
                                    text: response.message,
                                    icon: "success"
                                });

                                const filter_data = peminjaman_detail.filter(value => value.id !==
                                    parseInt(id))

                                peminjaman_detail = [];

                                peminjaman_detail = filter_data

                                loadData()

                                $("#no_identitas").removeClass("is-invalid")
                                $("#no_identitas_error").text("")

                                $("#isbn").val("")
                                $("#isbn").removeClass("is-invalid")
                                $("#isbn_error").text("")

                                $("#data-buku").empty()
                            } else {
                                Swal.fire({
                                    text: response.message,
                                    icon: "error"
                                });
                            }
                        },
                    });
                }
            })
        }

        function loadData() {
            $("#data-peminjamanbuku").empty()

            if (peminjaman_detail.length > 0) {
                peminjaman_detail.map(value => {
                    $("#data-peminjamanbuku").append(
                        `
                        <tr>
                            <td>${value.judul}</td>
                            <td>${value.kategori_nama}</td>
                            <td>${value.penulis}</td>
                            <td>${value.tahun_terbit}</td>
                            <td>${value.tanggal_pinjam}</td>
                            <td>${value.tanggal_kembali}</td>
                            <td>
                                <button type="button" class="btn btn-danger d-flex align-items-center justify-content-center" onclick="batalkanpeminjamanbuku(\'${value.id}\')" style="width: 110px;"><i class="fa fa-refresh me-1"></i> Batalkan</button>
                            </td>
                        </tr>
                        `
                    )
                })
            } else {
                $("#data-peminjamanbuku").append(
                    `
                    <tr>
                        <td colspan="7" style="text-align: center;">Peminjaman Buku Masih Kosong</th>
                    </tr>
                    `
                )
            }
        }
    </script>
@endpush
