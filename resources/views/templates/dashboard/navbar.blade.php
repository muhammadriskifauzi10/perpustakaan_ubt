<nav class="sb-topnav navbar navbar-expand navbar-dark" id="nav">
    <!-- Navbar Brand-->
    <a class="navbar-brand ps-3 d-flex align-items-center gap-2" href="/" target="_blank">
        <img src="{{ asset('img/brand/ubt-logo.webp') }}" alt="Logo" width="30" height="30">
        <strong>{{ env('APP_NAME') }}</strong>
    </a>
    <!-- Sidebar Toggle-->
    <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!">
        <i class="fa fa-navicon"></i>
    </button>
    <!-- Navbar Search-->
    {{-- <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
        <div class="input-group">
            <input class="form-control" type="text" placeholder="Search for..." aria-label="Search for..." aria-describedby="btnNavbarSearch" />
            <button class="btn btn-primary" id="btnNavbarSearch" type="button"><i class="fas fa-search"></i></button>
        </div>
    </form> --}}
    <!-- Navbar-->
    {{-- <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4"> --}}
    <div class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
    </div>
    <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button"
                data-bs-toggle="dropdown" aria-expanded="false">
                {{ auth()->user()->username }}
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-100 btn btn-link text-danger text-decoration-none fw-bold">
                            Keluar
                        </button>
                    </form>
                </li>
            </ul>
        </li>
    </ul>
</nav>
