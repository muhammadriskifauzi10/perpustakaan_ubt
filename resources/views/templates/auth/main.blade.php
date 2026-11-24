<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="cache-control" content="no-cache, must-revalidate, post-check=0, pre-check=0">
    <meta http-equiv="expires" content="0">
    <meta http-equiv="pragma" content="no-cache">
    <title>{{ $judul }}</title>

    <!-- Favicon -->
    <link href="{{ asset('img/brand/brand.png') }}" rel="icon">

    {{-- Bootstrap 5 CSS --}}
    <link rel="stylesheet" href="{{ asset('css/bootstrap.admin.template.css') }}" />

    {{-- Icons --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    {{-- Sweet alert CSS --}}
    <link rel="stylesheet" type="text/css" href="{{ asset('css/sweetalert2.min.css') }}">

    {{-- My style --}}
    <link rel="stylesheet" href="{{ asset('css/universal.css') }}" />

    @yield('mystyles')
</head>

<body>
    <div id="layoutAuthentication">
        <div id="layoutAuthentication_content">
            <main>
                @yield('contents')
            </main>
        </div>
    </div>

    {{-- Jquery JS --}}
    <script src="{{ asset('js/jquery.min.js') }}"></script>

    {{-- Universal JS --}}
    <script src="{{ asset('js/universal.js') }}"></script>

    {{-- Sweet alert JS --}}
    <script src="{{ asset('js/sweetalert2.min.js') }}"></script>

    <script>
        // Session Success
        let existsMessageSuccess = "{{ Session::has('messageSuccess') }}";
        let getMessageSuccess = "{{ Session::get('messageSuccess') }}";
        if (existsMessageSuccess) {
            Swal.fire({
                text: getMessageSuccess,
                icon: "success"
            });
        }

        // Session Failed
        let existsMessageFailed = "{{ Session::has('messageFailed') }}";
        let getMessageFailed = "{{ Session::get('messageFailed') }}";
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
