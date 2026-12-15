@extends('templates.guests.main')

@section('mystyles')
    <style>
        html {
            scroll-behavior: smooth;
            min-height: 100%;
        }

        body {
            background: #f8fafc;
            overflow-x: hidden;
            margin: 0;
        }

        /* PAGE WRAPPER */
        .detail-page-wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .detail-page-content {
            flex: 1 0 auto;
            width: 100%;
        }

        /* NAVBAR */
        .detail-navbar {
            background: #fff;
            border-bottom: 1px solid #edf0f4;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .detail-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            color: #212529;
            text-decoration: none;
        }

        .detail-brand img {
            width: 42px;
            height: 42px;
            object-fit: contain;
        }

        /* HERO */
        .detail-hero {
            position: relative;
            background:
                linear-gradient(rgba(var(--bs-danger-rgb), .75),
                    rgba(var(--bs-danger-rgb), .75)),
                url('/img/jumbotron.jpg') center/cover no-repeat;
            padding: 55px 20px;
            color: #fff;
            text-align: center;
            border-radius: 0 0 30px 30px;
        }

        .detail-hero h1 {
            font-size: clamp(25px, 4vw, 36px);
            font-weight: 800;
            margin-bottom: 8px;
        }

        .detail-hero p {
            margin: 0;
            color: rgba(255, 255, 255, .85);
            font-size: 14px;
        }

        /* CONTENT */
        .detail-container {
            width: 100%;
            max-width: 1050px;
            margin: 0 auto;
            padding: 35px 20px 65px;
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: #495057;
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            margin-bottom: 22px;
            transition: .2s;
        }

        .back-button:hover {
            color: var(--bs-danger);
            transform: translateX(-3px);
        }

        /* BOOK CARD */
        .detail-card {
            background: #fff;
            border: 1px solid #edf0f4;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(15, 23, 42, .06);
            overflow: hidden;
        }

        .detail-card-body {
            padding: 35px;
        }

        .book-cover-wrapper {
            background: #f8fafc;
            border: 1px solid #edf0f4;
            border-radius: 13px;
            padding: 25px;
            text-align: center;
            height: 100%;
        }

        .book-cover-detail {
            width: 100%;
            max-width: 230px;
            height: 320px;
            object-fit: contain;
            border-radius: 8px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, .12);
        }

        .book-info {
            padding-left: 20px;
        }

        .book-category {
            display: inline-block;
            background: rgba(var(--bs-danger-rgb), .1);
            color: var(--bs-danger);
            padding: 7px 13px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .book-info h2 {
            font-size: clamp(22px, 3vw, 30px);
            font-weight: 800;
            color: #212529;
            line-height: 1.4;
            margin-bottom: 25px;
        }

        .info-heading {
            font-size: 15px;
            font-weight: 750;
            color: #343a40;
            margin-bottom: 15px;
        }

        .book-information {
            width: 100%;
            margin: 0;
        }

        .book-information tr {
            border-bottom: 1px solid #edf0f4;
        }

        .book-information tr:last-child {
            border-bottom: none;
        }

        .book-information th,
        .book-information td {
            padding: 13px 5px;
            font-size: 13px;
            vertical-align: top;
        }

        .book-information th {
            width: 135px;
            color: #64748b;
            font-weight: 600;
        }

        .book-information td {
            color: #212529;
            font-weight: 600;
        }

        /* AVAILABILITY */
        .availability-box {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #f8fafc;
            border: 1px solid #edf0f4;
            border-radius: 12px;
            padding: 15px;
            margin-top: 20px;
        }

        .availability-box small {
            color: #64748b;
            font-size: 12px;
        }

        .availability-box strong {
            display: block;
            font-size: 18px;
            color: #212529;
        }

        /* FOOTER */
        .detail-footer {
            flex-shrink: 0;
            width: 100%;
            margin-top: auto;
            background: var(--bs-danger);
            color: rgba(255, 255, 255, .9);
            text-align: center;
            padding: 22px 15px;
            font-size: 13px;
        }

        /* RESPONSIVE */
        @media (max-width: 767px) {
            .detail-hero {
                padding: 40px 15px;
            }

            .detail-container {
                padding: 25px 15px 45px;
            }

            .detail-card-body {
                padding: 20px;
            }

            .book-cover-wrapper {
                height: auto;
                margin-bottom: 25px;
            }

            .book-cover-detail {
                max-width: 180px;
                height: 250px;
            }

            .book-info {
                padding-left: 0;
            }

            .book-info h2 {
                margin-bottom: 20px;
            }

            .book-information th {
                width: 115px;
            }
        }
    </style>
@endsection

@section('contents')
    <div class="detail-page-wrapper">

        {{-- NAVBAR --}}
        <nav class="navbar navbar-expand-lg detail-navbar">
            <div class="container">
                <a href="/" class="detail-brand">
                    <img src="{{ asset('img/brand/ubt-logo.webp') }}" alt="Logo UBT">
                    <div>
                        <div>{{ env('APP_NAME') }}</div>
                        <small class="text-muted" style="font-size: 10px; font-weight: 400;">
                            Digital Library
                        </small>
                    </div>
                </a>

                @if (auth()->check())
                    <a href="{{ env('APP_URL') }}/dashboard" class="btn btn-danger text-white px-3">
                        <i class="fa fa-sign-in-alt me-1"></i>
                        Masuk ke Dashboard
                    </a>
                @else
                    <a href="{{ \App\Http\Middleware\Sso::getLoginLink() }}" class="btn btn-danger text-white px-3">
                        <i class="fa fa-sign-in-alt me-1"></i>
                        Masuk dengan SSO
                    </a>
                @endif
            </div>
        </nav>

        {{-- KONTEN UTAMA --}}
        <main class="detail-page-content">
            {{-- HERO --}}
            <section class="detail-hero">
                <div class="container">
                    <h1>Detail Buku</h1>
                    <p>Informasi lengkap koleksi buku perpustakaan</p>
                </div>
            </section>
            {{-- DETAIL BUKU --}}
            <div class="detail-container">
                <a href="{{ url('/') }}" class="back-button">
                    <i class="fa fa-arrow-left"></i>
                    Kembali ke Koleksi Buku
                </a>
                <div class="detail-card">
                    <div class="detail-card-body">
                        <div class="row">
                            {{-- COVER BUKU --}}
                            <div class="col-md-4 mb-4 mb-md-0">
                                <div class="book-cover-wrapper">
                                    <img src="{{ $buku->image ? asset('img/cover/' . $buku->image) : asset('img/cover/default.png') }}"
                                        alt="{{ $buku->title }}" class="book-cover-detail"
                                        onerror="this.onerror=null;this.src='{{ asset('img/cover/default.png') }}';">
                                </div>
                            </div>

                            {{-- INFORMASI BUKU --}}
                            <div class="col-md-8">
                                <div class="book-info">
                                    <span class="book-category">
                                        <i class="fa fa-bookmark me-1"></i>
                                        {{ $buku->kategoribuku->nama ?? 'Tanpa Kategori' }}
                                    </span>
                                    <h2>{{ $buku->title ?? 'Tanpa Judul' }}</h2>
                                    <h6 class="mt-4 info-heading">
                                        <i class="fa fa-info-circle text-danger me-2"></i>
                                        Informasi Buku
                                    </h6>
                                    <table class="book-information">
                                        <tbody>
                                            <tr>
                                                <th>ISBN / ISSN</th>
                                                <td>{{ $buku->isbn_issn ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <th>Penulis</th>
                                                <td>
                                                    {{ $buku->penulisbuku->nama ?? ($buku->author ?? '-') }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>Penerbit</th>
                                                <td>{{ $buku->penerbitbuku->nama ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <th>Tahun Terbit</th>
                                                <td>{{ $buku->publish_year ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <th>Jumlah Buku</th>
                                                <td>{{ $buku->jumlah_buku ?? 0 }} Buku</td>
                                            </tr>
                                        </tbody>
                                    </table>

                                    <div class="availability-box d-flex align-items-center justify-content-between">
                                        <div>
                                            <small>Buku Tersedia</small>
                                            <strong>{{ $buku->jumlah_buku }} Buku</strong>
                                        </div>
                                        <div>
                                            <small>Buku Dipinjam</small>
                                            <strong>{{ $buku->buku_dipinjam }} Buku</strong>
                                        </div>
                                    </div>

                                    <h6 class="mt-4 info-heading">
                                        <i class="fa fa-history text-danger me-2"></i>
                                        Informasi Peminjaman Aktif
                                    </h6>

                                    @if ($peminjaman->count() > 0)
                                        <div class="table-responsive">
                                            <table class="book-information">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th width="50">No</th>
                                                        <th>Tanggal Pinjam</th>
                                                        <th>Tanggal Kembali</th>
                                                        <th width="120" class="text-center">Jumlah</th>
                                                        <th width="120" class="text-center">Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($peminjaman as $index => $item)
                                                        <tr>
                                                            <td>{{ $index + 1 }}</td>

                                                            <td>
                                                                {{ $item->tanggal_pinjam ? \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d/m/Y H:i') : '-' }}
                                                            </td>

                                                            <td>
                                                                {{ $item->tanggal_kembali ? \Carbon\Carbon::parse($item->tanggal_kembali)->format('d/m/Y H:i') : '-' }}
                                                            </td>

                                                            <td class="text-center">
                                                                {{ $item->detail->sum('jumlah_buku') }} Buku
                                                            </td>

                                                            <td class="text-center">
                                                                <span class="badge bg-success">
                                                                    Masih Dipinjam
                                                                </span>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <div class="availability-box d-flex align-items-center justify-content-center">
                                            <small>Belum ada peminjaman aktif untuk buku ini.</small>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        {{-- FOOTER --}}
        <footer class="detail-footer">
            <p>
                {!! nl2br($aplikasi->jam_operasional) !!}
            </p>
            &copy; {{ date('Y') }} {{ env('APP_NAME') }}. All Rights Reserved.
        </footer>

    </div>
@endsection
