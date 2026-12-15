@extends('templates.guests.main')

@section('mystyles')
    <style>
        html {
            scroll-behavior: smooth;
        }

        body {
            overflow-x: hidden;
            background: #f8fafc;
        }

        /* LAYOUT AGAR FOOTER SELALU DI BAWAH */
        .library-page {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .library-content {
            flex: 1;
        }

        /* NAVBAR */
        .library-navbar {
            background: #fff;
            border-bottom: 1px solid #edf0f4;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .library-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            color: #212529;
            text-decoration: none;
        }

        .library-brand img {
            width: 42px;
            height: 42px;
            object-fit: contain;
        }

        .library-navbar .nav-link {
            color: #495057;
            font-weight: 500;
            font-size: 14px;
        }

        .library-navbar .nav-link:hover {
            color: var(--bs-danger);
        }

        /* HERO */
        .library-hero {
            position: relative;
            background:
                linear-gradient(rgba(var(--bs-danger-rgb), .5),
                    rgba(var(--bs-danger-rgb), .5)),
                url('/img/jumbotron.jpg') center/cover no-repeat;
            padding: 90px 20px 100px;
            text-align: center;
            color: white;
            border-radius: 0 0 35px 35px;
        }

        .library-hero h1 {
            font-size: clamp(28px, 4vw, 42px);
            font-weight: 800;
            margin-bottom: 12px;
        }

        .library-hero p {
            color: rgba(255, 255, 255, .85);
            font-size: 16px;
        }

        /* SEARCH */
        .library-search {
            max-width: 680px;
            margin: 35px auto 0;
            background: #fff;
            padding: 8px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            box-shadow: 0 12px 35px rgba(0, 0, 0, .18);
        }

        .library-search i {
            color: #64748b;
            font-size: 19px;
            margin: 0 12px;
        }

        .library-search input {
            flex: 1;
            min-width: 0;
            border: none;
            outline: none;
            padding: 12px 5px;
            font-size: 14px;
            color: #1e293b;
        }

        .library-search button {
            border: none;
            padding: 12px 23px;
            border-radius: 8px;
            font-weight: 600;
        }

        /* SECTION */
        .library-section {
            max-width: 1250px;
            margin: auto;
            padding: 45px 20px 60px;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
        }

        .section-heading h4 {
            font-size: 21px;
            font-weight: 750;
            color: #212529;
            margin: 0;
        }

        .section-heading p {
            color: #64748b;
            font-size: 13px;
            margin: 5px 0 0;
        }

        /* BOOK SLIDER */
        .book-slider-wrapper {
            position: relative;
            width: 100%;
        }

        .book-slider {
            display: flex;
            gap: 22px;
            overflow-x: auto;
            overflow-y: hidden;
            padding: 8px 3px 20px;
            scroll-behavior: smooth;
            -webkit-overflow-scrolling: touch;

            /* Sembunyikan scrollbar */
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .book-slider::-webkit-scrollbar {
            display: none;
            width: 0;
            height: 0;
        }

        .book-item {
            flex: 0 0 165px;
            width: 165px;
            cursor: pointer;
            transition: transform .25s ease;
        }

        .book-item:hover {
            transform: translateY(-6px);
        }

        .book-cover {
            width: 165px;
            height: 225px;
            background: #e9ecef;
            border-radius: 9px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(15, 23, 42, .13);
        }

        .book-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .book-title {
            font-size: 13px;
            font-weight: 700;
            color: #343a40;
            margin-top: 12px;
            line-height: 1.5;
        }

        /* ARROW DESKTOP */
        .slider-arrow {
            position: absolute;
            top: 95px;
            z-index: 5;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: none;
            background: #fff;
            color: var(--bs-danger);
            box-shadow: 0 3px 12px rgba(0, 0, 0, .18);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: .2s;
        }

        .slider-arrow:hover {
            background: var(--bs-danger);
            color: #fff;
        }

        .slider-arrow:disabled {
            opacity: .35;
            cursor: not-allowed;
        }

        .slider-arrow-left {
            left: -18px;
        }

        .slider-arrow-right {
            right: -18px;
        }


        /* LOADING DOTS */
        .book-loading {
            width: 100%;
            min-width: 100%;
            min-height: 230px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            gap: 12px;
            color: #6c757d;
            font-size: 13px;
            flex: 0 0 100%;
        }

        .loading-dots {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
        }

        .loading-dots span {
            width: 9px;
            height: 9px;
            background: var(--bs-danger);
            border-radius: 50%;
            animation: dotLoading 1.2s infinite ease-in-out;
        }

        .loading-dots span:nth-child(2) {
            animation-delay: .2s;
        }

        .loading-dots span:nth-child(3) {
            animation-delay: .4s;
        }

        @keyframes dotLoading {

            0%,
            80%,
            100% {
                transform: scale(.5);
                opacity: .4;
            }

            40% {
                transform: scale(1);
                opacity: 1;
            }
        }

        /* EMPTY STATE */
        .book-empty {
            width: 100%;
            text-align: center;
            color: #6c757d;
            padding: 45px 10px;
        }

        /* FOOTER */
        .library-footer {
            margin-top: auto;
            background: var(--bs-danger);
            color: rgba(255, 255, 255, .9);
            text-align: center;
            padding: 22px 15px;
            font-size: 13px;
        }

        /* RESPONSIVE */
        @media (max-width: 767px) {
            .library-hero {
                padding: 65px 18px 75px;
            }

            .library-hero p {
                font-size: 14px;
            }

            .library-search {
                margin-top: 25px;
            }

            .library-search button {
                padding: 12px 14px;
                font-size: 13px;
            }

            .book-item {
                flex-basis: 135px;
                width: 135px;
            }

            .book-cover {
                width: 135px;
                height: 190px;
            }

            .library-section {
                padding: 35px 15px 45px;
            }

            /* Panah tidak ditampilkan di mobile */
            .slider-arrow {
                display: none !important;
            }
        }

        .book-item {
            display: block;
            color: inherit;
            text-decoration: none;
        }

        .book-item:hover .book-title {
            color: var(--bs-danger);
        }
    </style>
@endsection

@section('contents')
    <div class="library-page">

        <div class="library-content">

            {{-- NAVBAR --}}
            <nav class="navbar navbar-expand-lg library-navbar">
                <div class="container">

                    <a href="/" class="library-brand">
                        <img src="{{ asset('img/brand/ubt-logo.webp') }}" alt="Logo UBT">

                        <div>
                            <div>{{ env('APP_NAME') }}</div>
                            <small class="text-muted" style="font-size: 10px; font-weight: 400;">
                                Digital Library
                            </small>
                        </div>
                    </a>

                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#libraryNavbar">
                        <i class="fa fa-bars"></i>
                    </button>

                    <div class="collapse navbar-collapse" id="libraryNavbar">
                        <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                            @if (auth()->check())
                                <li class="nav-item">
                                    <a href="{{ env('APP_URL') }}/dashboard" class="btn btn-danger text-white px-3">
                                        <i class="fa fa-sign-in-alt me-1"></i>
                                        Masuk ke Dashboard
                                    </a>
                                </li>
                            @else
                                <li class="nav-item">
                                    <a href="{{ \App\Http\Middleware\Sso::getLoginLink() }}"
                                        class="btn btn-danger text-white px-3">
                                        <i class="fa fa-sign-in-alt me-1"></i>
                                        Masuk dengan SSO
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </div>

                </div>
            </nav>

            {{-- HERO / SEARCH --}}
            <section class="library-hero">

                <div class="container">

                    <h1>Temukan Buku Favorit Anda</h1>

                    <p>
                        Jelajahi berbagai koleksi buku dan temukan pengetahuan baru
                        di perpustakaan kami.
                    </p>

                    <form class="library-search" id="formSearchBuku">

                        <i class="fa fa-search"></i>

                        <input type="text" id="searchBuku" placeholder="Cari judul buku, penulis, atau penerbit...">

                        <button type="submit" class="btn btn-danger">
                            Cari Buku
                        </button>

                    </form>

                </div>

            </section>

            {{-- KATALOG BUKU --}}
            <section class="library-section" id="katalog">

                <div class="section-heading">

                    <div>
                        <h4>Koleksi Buku</h4>
                        <p>Jelajahi berbagai koleksi buku perpustakaan kami.</p>
                    </div>

                </div>

                <div class="book-slider-wrapper">

                    {{-- ARROW KIRI --}}
                    <button type="button" class="slider-arrow slider-arrow-left" id="slideLeft"
                        aria-label="Buku sebelumnya">
                        <i class="fa fa-chevron-left"></i>
                    </button>

                    {{-- DAFTAR BUKU --}}
                    <div class="book-slider" id="bookSlider">

                        {{-- LOADING AWAL --}}
                        <div class="book-loading">
                            <div class="loading-dots">
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>

                            <div>Memuat koleksi buku...</div>
                        </div>

                    </div>

                    {{-- ARROW KANAN --}}
                    <button type="button" class="slider-arrow slider-arrow-right" id="slideRight"
                        aria-label="Buku berikutnya">
                        <i class="fa fa-chevron-right"></i>
                    </button>

                </div>

            </section>

        </div>

        {{-- FOOTER --}}
        <footer class="library-footer">
            <p>
                {!! nl2br($aplikasi->jam_operasional) !!}
            </p>
            &copy; {{ date('Y') }} {{ env('APP_NAME') }}. All Rights Reserved.
        </footer>
    </div>
@endsection


@push('myscripts')
    <script>
        $(document).ready(function() {

            let semuaBuku = [];

            const $slider = $('#bookSlider');
            const $searchForm = $('#formSearchBuku');
            const $searchInput = $('#searchBuku');

            // =====================================
            // MENAMPILKAN BUKU
            // =====================================

            function tampilkanBuku(data) {

                $slider.empty();

                if (!data || data.length === 0) {

                    $slider.html(`
                        <div class="book-empty">
                            <i class="fa fa-book fa-2x mb-3"></i>
                            <p class="mb-0">Buku tidak ditemukan.</p>
                        </div>
                    `);

                    updateArrow();
                    return;
                }

                data.forEach(function(buku) {

                    let cover = buku.cover ?
                        buku.cover :
                        '/img/cover/default.png';

                    let judul = $('<div>')
                        .text(buku.judul || 'Tanpa Judul')
                        .html();

                    let linkDetail = buku.id ?
                        buku.id :
                        '#';

                    $slider.append(`
                        <a href="${linkDetail}" class="book-item text-decoration-none">

                            <div class="book-cover">
                                <img
                                    src="${cover}"
                                    alt="${judul}"
                                    onerror="this.onerror=null;this.src='/img/cover/default.png';"
                                >
                            </div>

                            <div class="book-title">
                                ${judul}
                            </div>

                        </a>
                    `);

                });

                updateArrow();
            }

            // =====================================
            // LOADING DI TENGAH SLIDER
            // =====================================
            function tampilkanLoading() {

                $slider.html(`
                <div class="book-loading">
                    <div class="loading-dots">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>

                    <div>Memuat koleksi buku...</div>
                </div>
            `);

                updateArrow();
            }


            // =====================================
            // MENGAMBIL DATA BUKU DARI SERVER
            // =====================================
            function loadBuku() {

                tampilkanLoading();

                $.ajax({
                    url: "{{ route('datatabledaftarbuku') }}",
                    type: "POST",
                    dataType: "json",

                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },

                    success: function(response) {

                        semuaBuku = Array.isArray(response) ?
                            response :
                            (response.data || []);

                        tampilkanBuku(semuaBuku);
                    },

                    error: function(xhr) {

                        console.error(xhr.responseText);

                        $slider.html(`
                        <div class="book-empty">
                            <i class="fa fa-exclamation-circle fa-2x text-danger mb-3"></i>

                            <p class="text-danger mb-2">
                                Gagal memuat koleksi buku.
                            </p>

                            <button type="button"
                                class="btn btn-danger btn-sm"
                                id="btnReloadBuku">
                                <i class="fa fa-refresh me-1"></i>
                                Coba Lagi
                            </button>
                        </div>
                    `);

                        updateArrow();
                    }
                });

            }


            // =====================================
            // PENCARIAN BUKU
            // HANYA SAAT TOMBOL CARI DIKLIK
            // =====================================
            $searchForm.on('submit', function(e) {

                e.preventDefault();

                let keyword = $searchInput.val()
                    .toLowerCase()
                    .trim();

                if (keyword === '') {

                    tampilkanBuku(semuaBuku);
                    $slider.scrollLeft(0);

                    return;
                }

                let hasilPencarian = semuaBuku.filter(function(buku) {

                    let judul = (buku.judul || '').toLowerCase();
                    let kategori = (buku.kategori || '').toLowerCase();
                    let penulis = (buku.penulis || '').toLowerCase();
                    let penerbit = (buku.penerbit || '').toLowerCase();

                    return (
                        judul.includes(keyword) ||
                        kategori.includes(keyword) ||
                        penulis.includes(keyword) ||
                        penerbit.includes(keyword)
                    );

                });

                tampilkanBuku(hasilPencarian);

                $slider.scrollLeft(0);

            });


            // =====================================
            // JIKA INPUT DIKOSONGKAN
            // TAMPILKAN SEMUA BUKU
            // =====================================
            $searchInput.on('input', function() {

                if ($(this).val().trim() === '') {

                    tampilkanBuku(semuaBuku);
                    $slider.scrollLeft(0);

                }

            });


            // =====================================
            // TOMBOL PANAH KIRI
            // =====================================
            $('#slideLeft').on('click', function() {

                $slider[0].scrollBy({
                    left: -600,
                    behavior: 'smooth'
                });

            });


            // =====================================
            // TOMBOL PANAH KANAN
            // =====================================
            $('#slideRight').on('click', function() {

                $slider[0].scrollBy({
                    left: 600,
                    behavior: 'smooth'
                });

            });


            // =====================================
            // MENGATUR STATUS TOMBOL PANAH
            // =====================================
            function updateArrow() {

                if (!$slider.length) return;

                let element = $slider[0];

                let maxScroll = element.scrollWidth - element.clientWidth;

                $('#slideLeft').prop(
                    'disabled',
                    element.scrollLeft <= 0
                );

                $('#slideRight').prop(
                    'disabled',
                    maxScroll <= 0 ||
                    element.scrollLeft >= maxScroll - 5
                );

            }


            // =====================================
            // UPDATE PANAH SAAT SLIDER DIGESER
            // =====================================
            $slider.on('scroll', function() {
                updateArrow();
            });


            // =====================================
            // UPDATE PANAH SAAT UKURAN LAYAR BERUBAH
            // =====================================
            $(window).on('resize', function() {
                updateArrow();
            });


            // =====================================
            // TOMBOL COBA LAGI
            // =====================================
            $(document).on('click', '#btnReloadBuku', function() {
                loadBuku();
            });


            // =====================================
            // LOAD DATA PERTAMA KALI
            // =====================================
            loadBuku();

        });
    </script>
@endpush
