@extends('templates.dashboard.main')

@section('contents')
    <div class="container-fluid">
        <h1 class="mt-4">{{ $judul }}</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">{{ $judul }}</li>
        </ol>
    </div>
@endsection

@push('myscripts')
    <script>
        $(document).ready(function() {});
    </script>
@endpush
