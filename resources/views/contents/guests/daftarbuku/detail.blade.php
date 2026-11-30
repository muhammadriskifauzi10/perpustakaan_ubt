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
            <p class="lead m-0 text-light">Detail Buku</p>
            <p class="lead m-0 text-light">Kategori Buku: {{ $buku->kategoribuku->nama ?? '' }}</p>
        </div>
    </div>

    <div class="container-fluid mt-4">
        <div class="row">
            <div class="col-xl-8 m-auto">
                <a href="/" class="mb-4 d-inline-block text-decoration-none">
                    <i class="fa fa-arrow-left me-2"></i>
                    Kembali
                </a>
                <div class="card mb-4 border-1 border-primary">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-xl-4 text-center mb-4">
                                <img src="{{ asset('img/cover/' . $buku->image) }}" alt="Cover Buku" class="img-fluid"
                                    style="max-width: 160px;">
                            </div>
                            <div class="col-xl-8">
                                <h5 class="m-0 mb-4 text-center">{{ $buku->title }}</h5>
                                <table class="table not-va m-0">

                                    <tbody>
                                        <tr>
                                            <th scope="row">ISBN / ISSN</th>
                                            <td width="10">:</td>
                                            <td>{{ $buku->isbn_issn ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th scope="row">Kategori</th>
                                            <td width="10">:</td>
                                            <td>{{ $buku->kategoribuku->nama ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th scope="row">Penulis</th>
                                            <td width="10">:</td>
                                            <td>{{ $buku->penulisbuku->nama ?? ($buku->author ?? '-') }}</td>
                                        </tr>
                                        <tr>
                                            <th scope="row">Penerbit</th>
                                            <td width="10">:</td>
                                            <td>{{ $buku->penerbitbuku->nama ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th scope="row">Tahun Terbit</th>
                                            <td width="10">:</td>
                                            <td>{{ $buku->publish_year ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th scope="row">Jumlah Buku</th>
                                            <td width="10">:</td>
                                            <td>{{ $buku->jumlah_buku ?? 0 }}</td>
                                        </tr>
                                        <tr>
                                            <th scope="row">Buku Tersedia</th>
                                            <td width="10">:</td>
                                            <td>{{ max(0, ($buku->jumlah_buku ?? 0) - ($buku->buku_dipinjam ?? 0)) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
