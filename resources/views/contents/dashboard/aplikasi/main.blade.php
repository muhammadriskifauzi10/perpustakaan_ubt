@extends('templates.dashboard.main')

@section('contents')
    <div class="container-fluid">
        <h1 class="mt-4">{{ $judul }}</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">{{ $judul }}</li>
        </ol>
        <div class="card mb-4 border-1 border-primary">
            <div class="card-body">
                <form action="{{ route('aplikasi.update') }}" method="POST" autocomplete="off">
                    @method('PUT')
                    @csrf
                    {{-- jam_operasional --}}
                    <div class="row mb-3">
                        <label for="jam_operasional" class="col-xl-2 col-form-label fw-bold">
                            Jam Operasional <sup class="text-danger">*</sup>
                        </label>

                        <div class="col-xl-10">
                            <textarea name="jam_operasional" class="form-control @error('jam_operasional') is-invalid @enderror"
                                placeholder="Masukkan deskripsi" id="jam_operasional" style="height: 100px;">{{ old('jam_operasional', $aplikasi->jam_operasional) }}</textarea>

                            @error('jam_operasional')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-success" id="btn-submit">
                            <i class="fa fa-send me-1"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('myscripts')
    <script>
        $(document).ready(function() {
            $('#tahunterbitpicker').datepicker({
                format: "yyyy",
                viewMode: "years",
                minViewMode: "years",
                autoclose: true
            });

            $("#btn-submit").on("click", function() {
                $("#btn-submit").html(`
                    <div class="spinner-border text-light" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    `)
                setTimeout(function() {
                    $("#btn-submit").prop("disabled", true)
                }, 1);
            })
        })
    </script>
@endpush
