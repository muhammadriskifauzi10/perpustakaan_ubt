@extends('templates.dashboard.main')

@section('contents')
    <div class="container-fluid">
        <h1 class="mt-4">Pengunjung</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Pengunjung</li>
        </ol>
        <div class="mb-2">
            <table>
                <tr>
                    <td>Total Dosen</td>
                    <td style="text-align: right; width: 20px;">:</td>
                    <td id="tot_dosen" style="text-align: center; width: 20px;"></td>
                </tr>
                <tr>
                    <td>Total Mahasiswa</td>
                    <td style="text-align: right; width: 20px;">:</td>
                    <td id="tot_mahasiswa" style="text-align: center; width: 20px;"></td>
                </tr>
            </table>
        </div>
        <div class="card mb-4 border-1 border-primary">
            <div class="card-body">
                <div class="row">
                    <div class="col-xl-4 mb-3">
                        <label for="min" class="form-label fw-600">Min Tanggal Kunjungan</label>
                        <input type="date" name="min" class="form-control" id="min"
                            value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="col-xl-4 mb-3">
                        <label for="max" class="form-label fw-600">Max Tanggal Kunjungan</label>
                        <input type="date" name="max" class="form-control" id="max"
                            value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="col-xl-4 mb-3">
                        <label for="jenis_pengunjung" class="form-label fw-600">Jenis Pengunjung</label>
                        <select class="form-select form-select-2" name="jenis_pengunjung" id="jenis_pengunjung"
                            style="width: 100%">
                            <option>Pilih Status</option>
                            <option value="Dosen">Dosen</option>
                            <option value="Mahasiswa">Mahasiswa</option>
                        </select>
                    </div>
                </div>
                <table class="table" id="datatablepengunjung" style="width: 100%">
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Tanggal Pengunjung</th>
                            <th scope="col">Jenis Pengunjung</th>
                            <th scope="col">Nama Pengunjung</th>
                            <th scope="col">NIDN/NIM</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('myscripts')
    <script>
        $(document).ready(function() {
            var datatablepengunjung = $("#datatablepengunjung").DataTable({
                processing: true,
                ajax: {
                    url: "{{ route('pengunjung.datatablepengunjung') }}",
                    type: "POST",
                    // dataSrc: "",
                    dataType: "json",
                    data: function(d) {
                        d.min = $("#min").val();
                        d.max = $("#max").val();
                        d.jenis_pengunjung = $("#jenis_pengunjung").val();
                    },
                    dataSrc: function(json) {
                        $("#tot_dosen").text(" " + json.tot_dosen)
                        $("#tot_mahasiswa").text(" " + json.tot_mahasiswa)
                        return json.data;
                    },
                },
                columns: [{
                        data: "no"
                    },
                    {
                        data: "tanggal_pengunjung",
                    },
                    {
                        data: "jenis_pengunjung",
                    },
                    {
                        data: "nama_pengunjung",
                    },
                    {
                        data: "no_identitas",
                    },
                ],
                dom: "lBfrtip",
                buttons: [{
                    extend: "excel",
                    text: "Export Excel",
                    filename: "pengunjung",
                    className: 'btn btn-success',
                    exportOptions: {
                        modifier: {
                            search: "none",
                        },
                    },
                }, ],
                scrollX: true,
            });

            $("#min, #max, #jenis_pengunjung").change(function() {
                datatablepengunjung.ajax.reload();
            });
        });
    </script>
@endpush
