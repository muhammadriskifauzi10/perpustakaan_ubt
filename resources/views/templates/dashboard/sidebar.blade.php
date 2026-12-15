<div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
        <div class="sb-sidenav-menu">
            <div class="nav">
                <a class="nav-link {{ request()->is('dashboard*') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <div class="sb-nav-link-icon"><i class="fa fa-dot-circle-o"></i></div>
                    Dashboard
                </a>
                @if (auth()->user()->type == 1 || auth()->user()->type == 2)
                    <div class="sb-sidenav-menu-heading">Bibliografi</div>
                    <a class="nav-link {{ request()->is('daftarbuku*') ? 'active' : '' }}"
                        href="{{ route('daftarbuku') }}">
                        <div class="sb-nav-link-icon"><i class="fa fa-dot-circle-o"></i></div>
                        Daftar Buku
                    </a>
                    <a class="nav-link {{ request()->is('inventaris/daftarbuku*') ? 'active' : '' }}"
                        href="{{ route('inventaris.daftarbuku') }}">
                        <div class="sb-nav-link-icon"><i class="fa fa-dot-circle-o"></i></div>
                        Daftar Buku inventaris
                    </a>
                    <a class="nav-link {{ request()->is('daftarkatalogpublikasi*') ? 'active' : '' }}"
                        href="{{ route('daftarkatalogpublikasi') }}">
                        <div class="sb-nav-link-icon"><i class="fa fa-dot-circle-o"></i></div>
                        Katalog Publikasi
                    </a>
                    <div class="sb-sidenav-menu-heading">Sirkulasi</div>
                    <a class="nav-link {{ request()->is('peminjamanbuku*') ? 'active' : '' }}"
                        href="{{ route('peminjamanbuku') }}">
                        <div class="sb-nav-link-icon"><i class="fa fa-dot-circle-o"></i></div>
                        Peminjaman
                    </a>
                    <a class="nav-link {{ request()->is('pengunjung*') ? 'active' : '' }}"
                        href="{{ route('pengunjung') }}">
                        <div class="sb-nav-link-icon"><i class="fa fa-dot-circle-o"></i></div>
                        Pengunjung
                    </a>
                    <div class="sb-sidenav-menu-heading">Pengaturan</div>
                    <a class="nav-link {{ request()->is('aplikasi*') ? 'active' : '' }}"
                        href="{{ route('aplikasi') }}">
                        <div class="sb-nav-link-icon"><i class="fa fa-dot-circle-o"></i></div>
                        Aplikasi
                    </a>
                @endif
            </div>
        </div>
        {{-- <div class="sb-sidenav-footer">
            <div class="small">Logged in as:</div>
            Start Bootstrap
        </div> --}}
    </nav>
</div>
