@extends('templates.dashboard.main')

@section('contents')
    <div class="container-fluid">
        <h1 class="mt-4">{{ $judul }}</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">{{ $judul }}</li>
        </ol>
        <div class="card mb-4 border-0" style="background-color: rgb(255 227 248)">
            <div class="card-body">
                <div class="row justify-content-center">
                    {{-- dari tanggal --}}
                    <div class="col-xl-3 mb-3">
                        <label for="dari_tanggal" class="form-label fw-600">Dari Tanggal</label>
                        <input type="date" class="form-control" id="dari_tanggal" value="{{ date('Y-m-01') }}">
                    </div>
                    {{-- sampai tanggal --}}
                    <div class="col-xl-3 mb-3">
                        <label for="sampai_tanggal" class="form-label fw-600">Sampai Tanggal</label>
                        <input type="date" class="form-control" id="sampai_tanggal" value="{{ date('Y-m-d') }}">
                    </div>
                    {{-- peminjam --}}
                    <div class="col-xl-3 mb-3">
                        <label for="no_identitas" class="form-label fw-bold">NIDN/NIM</label>
                        <select class="form-select form-select-2" name="no_identitas" id="no_identitas"
                            style="width: 100%;">
                            <option>Filter NIDN/NIM</option>
                            @foreach (\App\Models\Peminjaman::with('user')->get()->unique('no_identitas') as $row)
                                <option value="{{ $row->no_identitas }}">
                                    {{ $row->user->name }} | {{ $row->no_identitas }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    {{-- status --}}
                    <div class="col-xl-3 mb-3">
                        <label for="status" class="form-label fw-bold">Status</label>
                        <select class="form-select" name="status" id="status" style="width: 100%;">
                            <option>Filter Status</option>
                            <option value="0">Dibatalkan</option>
                            <option value="1">Belum Dikembalikan</option>
                            <option value="2">Sudah Dikembalikan</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
        <div class="mb-4">
            <a href="{{ route('peminjamanbuku.tambahpeminjamanbuku') }}" class="btn btn-dark">
                <i class="fa fa-plus me-1"></i>
                Pinjam
            </a>
        </div>
        <div class="card mb-4 border-1 border-dark">
            <div class="card-body">
                <table class="table" id="datatablepeminjamanbuku" style="width: 100%">
                    <thead>
                        <tr>
                            <th scope="col""></th>
                            <th scope="col">NO TRANSAKSI</th>
                            <th scope="col">TANGGAL PINJAM</th>
                            <th scope="col">TARGET TANGGAL KEMBALI</th>
                            <th scope="col">NAMA PEMINJAM</th>
                            <th scope="col">NIDN/NIM</th>
                            <th scope="col">JUMLAH BUKU</th>
                            <th scope="col" width="200">DENDA</th>
                            <th scope="col">STATUS</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('myscripts')
    <script>
        var table
        $(document).ready(function() {
            table = $("#datatablepeminjamanbuku").DataTable({
                processing: true,
                order: [
                    [1, 'desc']
                ],
                ajax: {
                    url: "{{ route('peminjamanbuku.datatablepeminjamanbuku') }}",
                    type: "POST",
                    // dataSrc: "",
                    dataType: "json",
                    data: function(d) {
                        d.dari_tanggal = $("#dari_tanggal").val();
                        d.sampai_tanggal = $("#sampai_tanggal").val();
                        d.no_identitas = $("#no_identitas").val();
                        d.status = $("#status").val();
                    },
                },
                columns: [{
                        data: "aksi"
                    },
                    {
                        data: "no_transaksi",
                    },
                    {
                        data: "tanggal_pinjam",
                    },
                    {
                        data: "tanggal_kembali",
                    },
                    {
                        data: "nama",
                        className: "text-left",
                    },
                    {
                        data: "identifier",
                    },
                    {
                        data: "pinjam",
                    },
                    {
                        data: "denda",
                    },
                    {
                        data: "status",
                        className: "text-center",
                    }
                ],
                scrollX: true,
                drawCallback: function() {
                    var tooltipTriggerList = [].slice.call(
                        document.querySelectorAll('[data-bs-toggle="tooltip"]')
                    );

                    tooltipTriggerList.map(function(tooltipTriggerEl) {
                        return new bootstrap.Tooltip(tooltipTriggerEl);
                    });
                },
            });

            $('#datatablepeminjamanbuku tbody').on('click', 'button.details-control', function() {
                let tr = $(this).closest('tr');
                let row = table.row(tr);
                let no_transaksi = $(this).data('detail');

                if (row.child.isShown()) {

                    row.child.hide();
                    tr.removeClass('shown');

                } else {

                    $.post("{{ route('peminjamanbuku.detail') }}", {
                        _token: '{{ csrf_token() }}',
                        no_transaksi: no_transaksi
                    }, function(response) {

                        if (response.error) {
                            console.log(response.error);
                        } else {
                            row.child(response.html).show();
                            tr.addClass('shown');
                        }

                    }).fail(function(xhr) {

                        alert("Gagal mengambil detail: " +
                            (xhr.responseJSON?.error || 'Terjadi kesalahan.'));

                    });

                }

            });

            $("#dari_tanggal, #sampai_tanggal, #no_identitas, #status").change(function() {
                table.ajax.reload();
            });
        });

        function onCancel(id) {
            Swal.fire({
                title: "Batalkan Peminjaman?",
                text: "Peminjaman akan dibatalkan dari daftar!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: '#25d366',
                cancelButtonColor: '#cc0000',
                confirmButtonText: 'Ya, batalkan!',
                cancelButtonText: 'Batal!'
            }).then((result) => {

                if (!result.isConfirmed) return;

                var formData = new FormData();
                formData.append("_token", '{{ csrf_token() }}');
                formData.append("id", id);

                $.ajax({
                    url: "{{ route('peminjamanbuku.cancel') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    beforeSend: function() {
                        Swal.fire({
                            title: 'Processing...',
                            text: 'Mohon tunggu...',
                            allowOutsideClick: false,
                            didOpen: () => Swal.showLoading()
                        });
                    },
                    success: function(response) {
                        Swal.close();

                        if (response.status == 200) {
                            Swal.fire({
                                title: "Success",
                                icon: response.icon,
                                text: response.message,
                                timer: 5000,
                                showConfirmButton: false
                            });

                            table.ajax.reload()
                        } else {
                            Swal.fire({
                                icon: response.icon,
                                text: response.message
                            });

                        }
                    },
                    error: function(xhr) {
                        Swal.close();

                        let message = 'Terjadi kesalahan';
                        let icon = 'error';

                        if (xhr.responseJSON) {
                            if (xhr.responseJSON.message) {
                                message = xhr.responseJSON.message;
                            }

                            if (xhr.responseJSON.icon) {
                                icon = xhr.responseJSON.icon;
                            }
                        }

                        Swal.fire({
                            icon: icon,
                            text: message
                        });
                    }
                });
            });
        }

        function onReturn(id, denda) {

            Swal.fire({
                title: 'Pengembalian Peminjaman',
                icon: 'warning',
                html: `
                    <div class="text-start">

                        <label class="form-label fw-bold">
                            Denda
                        </label>

                        <div class="input-group">
                            <span class="input-group-text">Rp.</span>
                            <input type="text"
                                id="input_denda"
                                class="form-control"
                                autocomplete="off">
                        </div>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonColor: '#25d366',
                cancelButtonColor: '#cc0000',
                confirmButtonText: 'Konfirmasi Pengembalian',
                cancelButtonText: 'Batal',

                didOpen: () => {

                    $('#input_denda').maskMoney({
                        allowNegative: false,
                        precision: 0,
                        thousands: '.',
                        decimal: ',',
                        allowZero: true
                    });

                    $('#input_denda').maskMoney('mask', denda);

                },
                preConfirm: () => {

                    let nominalDenda = $('#input_denda').val();

                    // Hapus titik pemisah ribuan
                    nominalDenda = nominalDenda.replace(/\./g, '');

                    if (nominalDenda === '' || isNaN(nominalDenda)) {
                        Swal.showValidationMessage('Nominal denda tidak valid.');
                        return false;
                    }

                    return parseInt(nominalDenda);
                }

            }).then((result) => {

                if (!result.isConfirmed) return;

                var formData = new FormData();
                formData.append("_token", '{{ csrf_token() }}');
                formData.append("id", id);
                formData.append("denda", result.value);

                $.ajax({
                    url: "{{ route('peminjamanbuku.return') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,

                    beforeSend: function() {
                        Swal.fire({
                            title: 'Processing...',
                            text: 'Mohon tunggu...',
                            allowOutsideClick: false,
                            didOpen: () => Swal.showLoading()
                        });
                    },

                    success: function(response) {

                        Swal.close();

                        if (response.status == 200) {

                            Swal.fire({
                                title: "Success",
                                icon: response.icon,
                                text: response.message,
                                timer: 5000,
                                showConfirmButton: false
                            });

                            table.ajax.reload();

                        } else {

                            Swal.fire({
                                icon: response.icon,
                                text: response.message
                            });

                        }
                    },

                    error: function(xhr) {

                        Swal.close();

                        let message = 'Terjadi kesalahan';
                        let icon = 'error';

                        if (xhr.responseJSON) {
                            message = xhr.responseJSON.message || message;
                            icon = xhr.responseJSON.icon || icon;
                        }

                        Swal.fire({
                            icon: icon,
                            text: message
                        });
                    }
                });
            });
        }
    </script>
@endpush
