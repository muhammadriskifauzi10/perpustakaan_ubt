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
                    {{-- buku --}}
                    <div class="col-xl-6 mb-3">
                        <label for="buku" class="form-label fw-bold">Buku</label>
                        <select class="form-select form-select-2" name="buku" id="buku" style="width: 100%;">
                            <option value="">Filter Buku</option>
                            @foreach (\App\Models\Buku::all() as $row)
                                <option value="{{ $row->id }}">{{ $row->title }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>
        <div class="mb-4">
            <button type="button" class="btn btn-primary" id="btnLihatId" disabled>
                <i class="fa fa-list-check me-1"></i>
                Cetak Item Terpilih (<span id="jumlahTerpilih">0</span>)
            </button>
        </div>
        <div class="card mb-4 border-1 border-dark">
            <div class="card-body">
                <table class="table" id="datatableinventarisbuku" style="width: 100%">
                    <thead>
                        <tr>
                            <th scope="col" width="50"></th>
                            <th scope="col" width="40" class="text-center align-middle">
                                <input type="checkbox" id="checkAll">
                            </th>
                            <th scope="col">KODE INVENTARIS</th>
                            <th scope="col">KODE BUKU</th>
                            <th scope="col" width="100">TANGGAL ORDER</th>
                            <th scope="col" width="100">TANGGAL DITERIMA</th>
                            <th scope="col">JUDUL</th>
                            <th scope="col" width="100">KATEGORI</th>
                            <th scope="col" width="100">PENULIS</th>
                            <th scope="col" width="100">PENERBIT</th>
                            <th scope="col" width="100">TAHUN TERBIT</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('myscripts')
    <script>
        var table;
        var selectedIds = [];
        $(document).ready(function() {
            table = $("#datatableinventarisbuku").DataTable({
                processing: true,
                paging: false,
                ajax: {
                    url: "{{ route('inventaris.datatabledaftarbuku') }}",
                    type: "POST",
                    // dataSrc: "",
                    dataType: "json",
                    data: function(d) {
                        d.buku = $("#buku").val();
                    },
                },
                columns: [{
                        data: "aksi",
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: "id",
                        orderable: false,
                        searchable: false,
                        className: "text-center align-middle",
                        render: function(data) {
                            return `
                                <input type="checkbox"
                                    class="check-item"
                                    value="${data}">
                            `;
                        }
                    },
                    {
                        data: "item_code",
                    },
                    {
                        data: "book_code",
                    },
                    {
                        data: "tanggal_order",
                    },
                    {
                        data: "tanggal_diterima",
                    },
                    {
                        data: "judul",
                    },
                    {
                        data: "kategori",
                        className: "text-center"
                    },
                    {
                        data: "penulis",
                        className: "text-center"
                    },
                    {
                        data: "penerbit",
                        className: "text-center"
                    },
                    {
                        data: "tahun_terbit",
                        className: "text-center"
                    },
                ],
                // dom: "lBfrtip",
                // buttons: [{
                //     extend: "excel",
                //     text: "Export Excel",
                //     filename: "daftar_buku",
                //     className: 'btn btn-success',
                //     exportOptions: {
                //         modifier: {
                //             search: "none",
                //         },
                //     },
                // }, ],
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

            $("#buku").change(function() {
                table.ajax.reload();
            });

            // Checkbox per baris
            $(document).on("change", ".check-item", function() {
                let id = String($(this).val());

                if ($(this).is(":checked")) {
                    if (!selectedIds.includes(id)) {
                        selectedIds.push(id);
                    }
                } else {
                    selectedIds = selectedIds.filter(item => item !== id);
                }

                updateSelected();
            });

            $("#checkAll").on("change", function() {
                let checked = $(this).is(":checked");

                $("#datatableinventarisbuku tbody input.check-item").each(function() {
                    let id = String($(this).val());

                    if (checked) {
                        if (!selectedIds.includes(id)) {
                            selectedIds.push(id);
                        }
                    } else {
                        selectedIds = selectedIds.filter(item => item !== id);
                    }
                });

                updateSelected();
            });

            table.on("draw", function() {
                updateSelected();
            });

            $("#btnLihatId").on("click", function() {
                if (selectedIds.length === 0) {
                    return;
                }

                Swal.fire({
                    title: 'Yakin ingin mencetak?',
                    text: `Anda akan mencetak ${selectedIds.length} item inventaris buku.`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#198754',
                    cancelButtonColor: '#dc3545',
                    confirmButtonText: 'Ya, Cetak!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        let form = $("<form>", {
                            method: "POST",
                            action: "{{ route('inventaris.cetak') }}",
                            target: "_blank"
                        });

                        form.append(
                            $("<input>", {
                                type: "hidden",
                                name: "_token",
                                value: "{{ csrf_token() }}"
                            })
                        );

                        selectedIds.forEach(function(id) {
                            form.append(
                                $("<input>", {
                                    type: "hidden",
                                    name: "ids[]",
                                    value: id
                                })
                            );
                        });

                        $("body").append(form);
                        form.submit();
                    }
                });
            });
        });

        function updateSelected() {
            let jumlah = selectedIds.length;

            $("#jumlahTerpilih").text(jumlah);
            $("#btnLihatId").prop("disabled", jumlah === 0);

            // Update checkbox berdasarkan ID yang tersimpan
            $("#datatableinventarisbuku tbody input.check-item").each(function() {
                $(this).prop("checked", selectedIds.includes(String($(this).val())));
            });

            // Update checkbox pilih semua
            let checkboxes = $("#datatableinventarisbuku tbody input.check-item");

            $("#checkAll").prop(
                "checked",
                checkboxes.length > 0 && checkboxes.filter(":checked").length === checkboxes.length
            );
        }

        function hapusItem(id) {
            Swal.fire({
                title: 'Anda yakin ingin hapus inventaris ini?',
                text: "Anda tidak akan dapat mengembalikan data ini!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#198754',
                cancelButtonColor: '#dc3545',
                confirmButtonText: 'Ya, yakin!',
                cancelButtonText: 'Tidak, batal!'
            }).then((result) => {
                if (result.isConfirmed) {
                    const formdata = new FormData()
                    formdata.append('id', id)

                    $.ajax({
                        url: "{{ route('inventaris.destroy') }}",
                        type: "POST",
                        data: formdata,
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
                    });
                }
            })
        }
    </script>
@endpush
