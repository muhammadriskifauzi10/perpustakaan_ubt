@extends('templates.dashboard.main')

@section('mystyles')
    <style>
        #identifier {
            font-size: 25px;
            font-weight: 600;
            text-align: center;
            padding: 15px;
            background: #700c0c;
            color: white
        }

        #identifier::placeholder {
            font-size: 18px;
            font-weight: 600;
            color: white;
        }
    </style>
@endsection
@section('contents')
    <div class="container-fluid">
        <h1 class="mt-4">{{ $judul }}</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">{{ $judul }}</li>
        </ol>
        <div class="card mb-4 border-0" style="background-color: rgb(255 227 248)">
            <div class="card-body">
                <div class="row justify-content-center mb-3">
                    {{-- tanggal --}}
                    <div class="col-xl-3 mb-3">
                        <label for="tanggal" class="form-label fw-600">Tanggal</label>
                        <input type="date" class="form-control" id="tanggal" value="{{ date('Y-m-d') }}">
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-xl-3 mb-3">
                        <form onsubmit="return false;" autocomplete="off">
                            <div class="text-center">
                                {{-- INPUT --}}
                                <input type="text" id="identifier" name="identifier" class="form-control form-control-lg"
                                    placeholder="SILAHKAN SCAN QR CODE" autofocus autocomplete="off" onchange="onScan()">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="card mb-4 border-1 border-dark">
            <div class="card-body">
                <table class="table" id="datatablepengunjung" style="width: 100%">
                    <thead>
                        <tr>
                            <th scope="col""></th>
                            <th scope="col">TANGGAL BERKUNJUNG</th>
                            <th scope="col">NIDN/NIM</th>
                            <th scope="col">NAMA PENGUNJUNG</th>
                            <th scope="col">LATAR BELAKANG</th>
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
            table = $("#datatablepengunjung").DataTable({
                processing: true,
                order: [
                    [1, 'desc']
                ],
                ajax: {
                    url: "{{ route('pengunjung.datatablepengunjung') }}",
                    type: "POST",
                    // dataSrc: "",
                    dataType: "json",
                    data: function(d) {
                        d.tanggal = $("#tanggal").val();
                    },
                },
                columns: [{
                        data: "nomor"
                    },
                    {
                        data: "tanggal_berkunjung",
                    },
                    {
                        data: "identifier",
                    },
                    {
                        data: "name",
                    },
                    {
                        data: "type",
                    }
                ],
                scrollX: true
            });

            $("#tanggal").change(function() {
                table.ajax.reload();
            });
        });

        function onScan() {
            Swal.fire({
                title: 'Memproses...',
                html: 'Mohon tunggu, sedang memproses scan pengunjung.',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: "{{ route('pengunjung.scan') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    identifier: $("#identifier").val(),
                },
                success: function(response) {
                    if (response.status == 201) {
                        Swal.fire({
                            icon: response.icon,
                            title: 'Berhasil!',
                            html: response.message,
                            confirmButtonText: 'OK'
                        }).then(() => {
                            table.ajax.reload();
                        });

                    } else {
                        Swal.fire({
                            icon: response.icon,
                            html: response.message
                        });
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: 'Terjadi kesalahan server'
                    });
                },
            });
        }
    </script>
@endpush
