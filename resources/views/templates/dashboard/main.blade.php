<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="cache-control" content="no-cache, must-revalidate, post-check=0, pre-check=0">
    <meta http-equiv="expires" content="0">
    <meta http-equiv="pragma" content="no-cache">
    <title>{{ isset($judul) ? config('app.name') . ' ' . $judul : config('app.name') }}</title>

    <!-- Favicon -->
    <link href="{{ asset('img/brand/brand.png') }}" rel="icon">

    {{-- clipboard css --}}
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap 5 CSS --}}
    <link rel="stylesheet" href="{{ asset('css/bootstrap.admin.template.css') }}" />

    {{-- Bootstrap CSS Select 2 --}}
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />

    {{-- Datatable CSS --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    {{-- Icons --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    {{-- Sweet alert CSS --}}
    <link rel="stylesheet" type="text/css" href="{{ asset('css/sweetalert2.min.css') }}">

    {{-- Picka Date CSS --}}
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">

    {{-- My style --}}
    <link rel="stylesheet" href="{{ asset('css/universal.css') }}" />

    @yield('mystyles')
</head>

<body class="sb-nav-fixed">
    @include('templates.dashboard.navbar')
    <div id="layoutSidenav">
        @include('templates.dashboard.sidebar')
        <div id="layoutSidenav_content">
            <main>
                @yield('contents')
            </main>
            {{-- @include('templates.dashboard.footer') --}}
        </div>
    </div>

    <!-- Modal Universal -->
    <div class="modal fade" id="universalModal" tabindex="-1" aria-labelledby="universalModalLabel" aria-hidden="true">
        <div class="modal-dialog" id="universalModalContent">
        </div>
    </div>

    {{-- Jquery JS --}}
    <script src="{{ asset('js/jquery.min.js') }}"></script>

    {{-- Bootstrap JS --}}
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.admin.template.js') }}"></script>

    {{-- Bootstrap JS Select 2 --}}
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.full.min.js"></script>

    {{-- Datatable JS --}}
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.colVis.min.js"></script>

    {{-- Picka Date JS --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>

    {{-- Money JS --}}
    <script src="{{ asset('js/money.js') }}"></script>

    {{-- Universal JS --}}
    <script src="{{ asset('js/universal.js') }}"></script>

    {{-- Sweet alert JS --}}
    <script src="{{ asset('js/sweetalert2.min.js') }}"></script>

    {{-- cliboard js --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/clipboard.js/2.0.10/clipboard.min.js"></script>

    <script>
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $(".form-select-2").select2({
                theme: "bootstrap-5",
                // selectionCssClass: "select2--small",
                // dropdownCssClass: "select2--small",
            });

            // Money
            $('.formatrupiah').maskMoney({
                allowNegative: false,
                precision: 0,
                thousands: '.'
            });
        })

        // Session Success
        let existsMessageSuccess = "{{ Session::has('success') }}";
        let getMessageSuccess = "{{ Session::get('success') }}";
        if (existsMessageSuccess) {
            Swal.fire({
                text: getMessageSuccess,
                icon: "success"
            });
        }

        // Session Warning
        let existsMessageWarning = "{{ Session::has('warning') }}";
        let getMessageWarning = "{{ Session::get('warning') }}";
        if (existsMessageWarning) {
            Swal.fire({
                text: getMessageWarning,
                icon: "warning"
            });
        }

        // Session Failed
        let existsMessageFailed = "{{ Session::has('failed') }}";
        let getMessageFailed = "{{ Session::get('failed') }}";
        if (existsMessageFailed) {
            Swal.fire({
                text: getMessageFailed,
                icon: "error"
            });
        }
    </script>
    @stack('myscripts')
</body>

</html>
