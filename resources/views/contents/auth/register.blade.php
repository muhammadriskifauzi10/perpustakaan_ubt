@extends('templates.auth.main')

@section('contents')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5">
                <div class="card shadow-sm border-0 rounded-lg mt-5">
                    <div class="card-header bg-yellow d-flex align-items-center justify-content-center">
                        <img src="{{ asset('img/brand/rsu.png') }}" width="300">
                    </div>
                    <div class="card-body">
                        <h4 class="text-center font-weight-light my-4">Daftar</h4>
                        <form action="{{ route('postregister') }}" method="POST" autocomplete="off">
                            @csrf
                            <div class="mb-3">
                                <label for="username" class="form-label fw-600">Nama Pengguna</label>
                                <input type="text" class="form-control" name="username" id="username"
                                    value="{{ old('username') }}" autofocus />
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label fw-600">Alamat Email</label>
                                <input type="email" class="form-control" name="email" id="email"
                                    value="{{ old('email') }}" />
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label fw-600">Kata Sandi</label>
                                <input type="password" class="form-control" name="password" id="password" />
                            </div>
                            <div class="mb-3">
                                <label for="password_confirmation" class="form-label fw-600">Ulangi Kata Sandi</label>
                                <input type="password" class="form-control" name="password_confirmation" id="password" />
                            </div>
                            <div class="d-flex mt-4 mb-0">
                                <button type="submit" class="btn-submit bg-yellow w-100" id="btn-request">Daftar</button>
                            </div>
                        </form>
                    </div>
                    {{-- <div class="card-footer text-center py-3">
                    <div class="small"><a href="register.html">Need an account? Sign up!</a></div>
                </div> --}}
                </div>
            </div>
        </div>
    </div>
@endsection
