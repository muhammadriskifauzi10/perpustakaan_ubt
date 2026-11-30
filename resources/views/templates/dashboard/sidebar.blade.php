<div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
        <div class="sb-sidenav-menu">
            <div class="nav">
                <a class="nav-link {{ request()->is('dashboard*') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <div class="sb-nav-link-icon"><i class="fa fa-dot-circle-o"></i></div>
                    Dashboard
                </a>
                @if (auth()->user()->role_id != 5 && auth()->user()->role_id != 6)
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
                    <div class="sb-sidenav-menu-heading">Anggota</div>
                    <a class="nav-link {{ request()->is('daftaranggota*') ? 'active' : '' }}"
                        href="{{ route('daftaranggota') }}">
                        <div class="sb-nav-link-icon"><i class="fa fa-dot-circle-o"></i></div>
                        Daftar Anggota
                    </a>
                    <div class="sb-sidenav-menu-heading">Sirkulasi</div>
                    <a class="nav-link {{ request()->is('peminjamanbuku*') ? 'active' : '' }}"
                        href="{{ route('peminjamanbuku') }}">
                        <div class="sb-nav-link-icon"><i class="fa fa-dot-circle-o"></i></div>
                        Peminjaman Buku
                    </a>
                    <div class="sb-sidenav-menu-heading">Laporan</div>
                    <a class="nav-link {{ request()->is('pengunjung*') ? 'active' : '' }}"
                        href="{{ route('pengunjung.daftarpengunjung') }}">
                        <div class="sb-nav-link-icon"><i class="fa fa-dot-circle-o"></i></div>
                        Pengunjung
                    </a>
                    @if (auth()->user()->role_id == 1)
                        <div class="sb-sidenav-menu-heading">Manajemen Pengguna</div>
                        <a class="nav-link {{ request()->is('role*') ? 'active' : '' }}" href="{{ route('role') }}">
                            <div class="sb-nav-link-icon"><i class="fa fa-dot-circle-o"></i></div>
                            Role
                        </a>
                        <a class="nav-link {{ request()->is('pengguna*') ? 'active' : '' }}"
                            href="{{ route('pengguna') }}">
                            <div class="sb-nav-link-icon"><i class="fa fa-dot-circle-o"></i></div>
                            Pengguna
                        </a>
                    @endif
                @endif
            </div>
        </div>
        {{-- <div class="sb-sidenav-footer">
            <div class="small">Logged in as:</div>
            Start Bootstrap
        </div> --}}
    </nav>
</div>
