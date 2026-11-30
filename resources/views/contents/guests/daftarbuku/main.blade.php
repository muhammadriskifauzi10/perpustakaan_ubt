@extends('templates.guests.main')

@section('mystyles')
    <style>
        .jumbotron {
            background: url('/img/jumbotron.jpg') no-repeat center center;
            background-size: cover;
            position: relative;
            overflow: hidden;
            border-bottom-left-radius: 50px;
            border-bottom-right-radius: 50px;
        }

        .jumbotron .overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.6);
            z-index: 1;
        }

        .jumbotron .col-xl-6 {
            position: relative;
            z-index: 2;
        }
    </style>
@endsection

@section('contents')
    <div class="jumbotron p-4">
        <div class="overlay"></div>
        <div class="col-xl-6 m-auto text-center">
            <a href="/" class="text-decoration-none">
                <img src="{{ asset('img/brand/ubt-logo.webp') }}" alt="Brand" class="img-fluid rounded-circle mb-3"
                    style="max-width: 90px;">
            </a>
            <h2 class="mb-3 text-light">{{ env('APP_NAME') }}</h2>
            <p class="lead m-0 text-light">Selamat datang di perpustakaan kami</p>
            <p class="lead mb-0 text-light">Temukan buku-buku favorit Anda disini!</p>
        </div>
    </div>

    <div class="container-fluid mt-4">
        <div class="row">
            <div class="col-xl-8 m-auto">
                <span href="/" class="mb-4 d-inline-block">
                    <i class="fa fa-book me-2"></i>
                    Daftar Buku
                </span>
                <div class="card mb-4 border-1 border-primary">
                    <div class="card-body">
                        <table class="table not-va" id="datatabledaftarbuku" style="width: 100%;">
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
        </div>
    </div>
@endsection

@push('myscripts')
    <script>
        $(document).ready(function() {
            var datatabledaftarbuku = $("#datatabledaftarbuku").DataTable({
                processing: true,
                ajax: {
                    url: "{{ route('datatabledaftarbuku') }}",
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
                scrollX: true,
            });
        });
    </script>
@endpush
