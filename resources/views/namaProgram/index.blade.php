<!doctype html>
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact" dir="ltr"
    data-theme="theme-default" data-assets-path="../../assets/" data-template="vertical-menu-template">

<head>
    <style>
        .btn-status {
            padding: 0.375rem;
            font-size: 1rem;
            line-height: 1.5;
        }

        /* Status badges */
        .badge {
            font-size: 0.85em;
            font-weight: 500;
            padding: 0.35em 0.65em;
        }

        /* Status buttons */
        .approve-btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
        }

        .reject-btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
        }

        /* Action buttons container */
        .d-flex.gap-1 {
            gap: 0.25rem;
        }

        /* Improved mobile responsiveness */
        .card-datatable.table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        /* Mobile optimizations */
        @media (max-width: 767.98px) {
            .dt-action-buttons .btn {
                padding: 0.375rem;
                font-size: 0.75rem;
            }

            .datatables-basic th,
            .datatables-basic td {
                white-space: nowrap;
                padding: 0.5rem;
            }

            .dropdown-menu {
                position: absolute !important;
            }

            .dataTables_length select,
            .dataTables_filter input {
                width: 100% !important;
            }

            .card-header {
                flex-direction: column !important;
                align-items: stretch !important;
            }

            .head-label {
                text-align: center !important;
                margin-bottom: 1rem;
            }

            .dt-action-buttons {
                justify-content: center !important;
                margin-top: 1rem;
            }
        }

        /* Image thumbnail sizing */
        .img-thumbnail {
            max-width: 50px;
            height: auto;
        }
    </style>

    @include('admin.css')
</head>

<body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- Menu -->
            @include('admin.sidebar')
            <!-- / Menu -->

            <!-- Layout container -->
            <div class="layout-page">
                <!-- Navbar -->
                @include('admin.navbar')
                <!-- / Navbar -->

                <!-- Content wrapper -->
                <div class="content-wrapper">
                    <!-- Content -->
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <h4 class="py-3 mb-4"><span class="text-muted fw-light">Dashboard/</span> Program</h4>

                        <!-- DataTable with Buttons -->
                        <div class="card">
                            <div class="card-datatable table-responsive pt-0">
                                <table class="datatables-basic table" id="kaskeluar-table">
                                    <thead>
                                        <tr>
                                            <th></th>
                                            <th>No</th>
                                            <th>Nama</th>
                                            <th>Deskripsi</th>
                                            {{-- <th>Anggaran</th> --}}
                                            {{-- <th>Status</th> --}}
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>


                        <!-- Modal Change Status -->
                        <div class="modal fade" id="changeStatusModal" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-sm" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Ganti Status</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <form id="form-change-status">
                                        @csrf
                                        <input type="hidden" id="status_id" name="id">
                                        <input type="hidden" id="current_status" name="current_status">

                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">Status Baru</label>
                                                <select class="form-select" id="new_status" name="status" required>
                                                    <option value="approve">Approve</option>
                                                    <option value="reject">Reject</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Catatan</label>
                                                <textarea class="form-control" id="status_catatan" name="catatan" rows="3"></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-label-secondary"
                                                data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Modal to add new record -->
                        <div class="offcanvas offcanvas-end" id="add-new-record">
                            <div class="offcanvas-header border-bottom">
                                <h5 class="offcanvas-title">Tambah Program Baru</h5>
                                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                                    aria-label="Close"></button>
                            </div>
                            <div class="offcanvas-body flex-grow-1">
                                <form class="add-new-record pt-0 row g-2" id="form-add-new-record"
                                    enctype="multipart/form-data">
                                    @csrf

                                    <!-- Nama Program -->
                                    <div class="col-sm-12">
                                        <label class="form-label">Nama</label>
                                        <div class="input-group input-group-merge">
                                            <span class="input-group-text"><i class="ti ti-calendar-event"></i></span>
                                            <input type="text" name="nama" class="form-control" placeholder="Nama"
                                                required>
                                        </div>
                                    </div>

                                    <!-- Alokasi Dana -->
                                    <div class="col-sm-12">
                                        <label class="form-label">Deskripsi</label>
                                        <input type="text" name="deskripsi" class="form-control"
                                            placeholder="Deskripsi" required>
                                    </div>

                                    <!-- Tombol -->
                                    <div class="col-sm-12 mt-3">
                                        <button type="submit"
                                            class="btn btn-primary data-submit me-sm-3 me-1">Simpan</button>
                                        <button type="reset" class="btn btn-outline-secondary"
                                            data-bs-dismiss="offcanvas">Batal</button>
                                    </div>
                                </form>
                            </div>
                        </div>



                        <!-- Edit Modal -->
                        <!-- Edit Modal -->
                        <div class="offcanvas offcanvas-end" id="edit-record">
                            <div class="offcanvas-header border-bottom">
                                <h5 class="offcanvas-title" id="editModalLabel">Edit Program</h5>
                                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                                    aria-label="Close"></button>
                            </div>
                            <div class="offcanvas-body flex-grow-1">
                                <form class="edit-record pt-0 row g-2" id="form-edit-record"
                                    enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" id="edit_id" name="id">

                                    <!-- Nama Program -->
                                    <div class="col-sm-12">
                                        <label class="form-label">Nama Program</label>
                                        <input type="text" id="edit_nama_program" name="nama_program"
                                            class="form-control" placeholder="Masukkan Nama Program" required>
                                    </div>

                                    <!-- Alokasi Dana -->
                                    <div class="col-sm-12">
                                        <label class="form-label">Alokasi Dana</label>
                                        <input type="text" id="edit_alokasi_dana" name="alokasi_dana"
                                            class="form-control" placeholder="Contoh: APBD / Dana Desa / Sponsor"
                                            required>
                                    </div>

                                    <!-- Anggaran -->
                                    <div class="col-sm-12">
                                        <label class="form-label">Anggaran</label>
                                        <input type="number" id="edit_anggaran" name="anggaran"
                                            class="form-control" placeholder="Masukkan anggaran" required>
                                    </div>

                                    <!-- Status -->
                                    <div class="col-sm-12">
                                        <label class="form-label">Status</label>
                                        <select id="edit_status" name="status" class="form-select">
                                            <option value="Dalam Proses">Dalam Proses</option>
                                            <option value="Selesai">Selesai</option>
                                        </select>
                                    </div>

                                    <!-- Tombol -->
                                    <div class="col-sm-12 mt-3">
                                        <button type="submit"
                                            class="btn btn-primary data-submit me-sm-3 me-1">Update</button>
                                        <button type="reset" class="btn btn-outline-secondary"
                                            data-bs-dismiss="offcanvas">Batal</button>
                                    </div>
                                </form>
                            </div>
                        </div>


                    </div>
                    <!-- / Content -->

                    @include('admin.footer')
                    <div class="content-backdrop fade"></div>
                </div>
                <!-- Content wrapper -->
            </div>
            <!-- / Layout page -->
        </div>

        <!-- Overlay -->
        <div class="layout-overlay layout-menu-toggle"></div>
        <!-- Drag Target Area To SlideIn Menu On Small Screens -->
        <div class="drag-target"></div>
    </div>
    <!-- / Layout wrapper -->
    @include('admin.alert')
    @include('admin.js')

    <script>
        $(document).ready(function() {
            var table = $('#kaskeluar-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('nama-program.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id',
                        visible: false
                    },
                    {
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'nama',
                        name: 'nama'
                    },
                    // {
                    //     data: 'latar_belakang',
                    //     name: 'latar_belakang'
                    // },
                    // {
                    //     data: 'tujuan',
                    //     name: 'tujuan'
                    // },
                    {
                        data: 'deskripsi',
                        name: 'deskripsi'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            console.log('Row data:', row); // Debugging

                            let statusButtons = '';
                            const status = (row.status || '').toLowerCase();

                            if (status === 'pending') {
                                statusButtons = `
                <button class="btn btn-sm btn-icon btn-status text-primary"
                    data-id="${row.id}"
                    data-status="${status}"
                    data-bs-toggle="tooltip"
                    title="Ganti Status">
                    <i class="ti ti-exchange"></i>
                </button>`;
                            }

                            return `
            <div class="d-flex gap-1">
                <a href="javascript:;" class="btn btn-sm btn-icon btn-primary edit-record" data-id="${row.id}">
                    <i class="ti ti-edit"></i>
                </a>
                <a href="javascript:;" class="btn btn-sm btn-icon btn-danger delete-record" data-id="${row.id}">
                    <i class="ti ti-trash"></i>
                </a>
                ${statusButtons}
            </div>`;
                        }
                    }
                ],
                dom: '<"card-header flex-column flex-md-row"<"head-label text-center"><"dt-action-buttons text-end pt-3 pt-md-0"B>><"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
                buttons: [{
                    text: '<i class="ti ti-plus me-sm-1"></i> <span class="d-none d-sm-inline-block">Tambah Program</span>',
                    className: 'create-new btn btn-primary',
                    action: function() {
                        $('#form-add-new-record')[0].reset();
                        $('#add-new-record').offcanvas('show');
                    }
                }],
                responsive: {
                    details: {
                        display: $.fn.dataTable.Responsive.display.modal({
                            header: function(row) {
                                var data = row.data();
                                return 'Detail ' + data.nama_kegiatan;
                            }
                        }),
                        type: 'column',
                        renderer: $.fn.dataTable.Responsive.renderer.tableAll()
                    }
                }
            });

            $('div.head-label').html('<h5 class="card-title mb-0">Program</h5>');

            // store
            $('#form-add-new-record').submit(function(e) {
                e.preventDefault();
                var formData = new FormData(this);

                // Show loading SweetAlert
                let swalInstance = Swal.fire({
                    title: 'Menyimpan Data',
                    html: 'Sedang memproses Penganggaran Program...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: "{{ route('nama-program.store') }}",
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    beforeSend: function() {
                        $('.data-submit').prop('disabled', true)
                            .html(
                                '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Menyimpan...'
                            );
                    },
                    success: function(response) {
                        $('#add-new-record').offcanvas('hide');
                        table.ajax.reload();

                        // Close loading and show success
                        swalInstance.close();
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: response.message || 'Kegiatan berhasil ditambahkan',
                            timer: 2000,
                            showConfirmButton: false,
                            timerProgressBar: true
                        });
                    },
                    error: function(xhr) {
                        // Close loading first
                        swalInstance.close();

                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            let errorMessages = Object.values(errors).map(msg =>
                                `<div>• ${msg}</div>`).join('');

                            Swal.fire({
                                icon: 'error',
                                title: 'Validasi Gagal',
                                html: `<div class="text-start">${errorMessages}</div>`,
                                confirmButtonText: 'Mengerti'
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: xhr.responseJSON?.message ||
                                    'Terjadi kesalahan. Silakan coba lagi.',
                                confirmButtonText: 'Mengerti'
                            });
                        }
                    },
                    complete: function() {
                        $('.data-submit').prop('disabled', false).html('Simpan');
                    }
                });
            });

            // destroy
            $(document).on('click', '.delete-record', function() {
                var id = $(this).data('id');
                var url = "{{ route('nama-program.destroy', ':id') }}".replace(':id', id);

                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Data yang dihapus tidak dapat dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: url,
                            type: 'DELETE',
                            data: {
                                _token: "{{ csrf_token() }}"
                            },
                            beforeSend: function() {
                                Swal.showLoading();
                            },
                            success: function(response) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil!',
                                    text: response.success ||
                                        'Data berhasil dihapus',
                                    timer: 1500,
                                    showConfirmButton: false
                                });
                                table.ajax.reload(null, false);
                            },
                            error: function(xhr) {
                                let errorMsg = xhr.responseJSON?.error ||
                                    'Terjadi kesalahan saat menghapus data';
                                Swal.fire(
                                    'Error!',
                                    errorMsg,
                                    'error'
                                );
                            }
                        });
                    }
                });
            });
        });


        // Edit record handler
        $(document).on('click', '.edit-record', function() {
            var id = $(this).data('id');
            var url = "{{ route('penganggaran.edit', ':id') }}".replace(':id', id);

            $.ajax({
                url: url,
                type: 'GET',
                success: function(response) {
                    if (response.success) {
                        // Populate form with response data
                        $('#edit_id').val(response.data.id);
                        $('#edit_nama_program').val(response.data.nama_program);
                        $('#edit_alokasi_dana').val(response.data.alokasi_dana);
                        $('#edit_anggaran').val(response.data.anggaran);
                        $('#edit_status').val(response.data.status);

                        $('#edit-record').offcanvas('show');
                    } else {
                        Swal.fire('Error!', response.message || 'Failed to load data', 'error');
                    }
                },
                error: function(xhr) {
                    Swal.fire('Error!', 'Failed to load program data', 'error');
                }
            });
        });

        // Handle edit form submission
        $('#form-edit-record').submit(function(e) {
            e.preventDefault();
            var id = $('#edit_id').val();
            var url = "{{ route('penganggaran.update', ':id') }}".replace(':id', id);
            var formData = $(this).serialize();

            Swal.fire({
                title: 'Memperbarui Data',
                html: 'Sedang memproses...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                headers: {
                    'X-HTTP-Method-Override': 'PUT'
                },
                success: function(response) {
                    $('#edit-record').offcanvas('hide');
                    $('#kaskeluar-table').DataTable().ajax.reload(null, false);

                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: response.message || 'Data berhasil diperbarui',
                        timer: 1500,
                        showConfirmButton: false
                    });
                },
                error: function(xhr) {
                    let errorMsg = xhr.responseJSON?.message || 'Terjadi kesalahan';
                    if (xhr.status === 422) {
                        errorMsg = Object.values(xhr.responseJSON.errors).join('<br>');
                    }

                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        html: errorMsg
                    });
                }
            });
        });

        // Handler untuk klik pada badge status
        $(document).on('click', '.badge-status', function() {
            const id = $(this).data('id');
            const currentStatus = $(this).data('status');

            // Set nilai form
            $('#status_id').val(id);
            $('#new_status').val(currentStatus);

            // Tampilkan modal
            $('#changeStatusModal').modal('show');
        });

        // Handler for status change button click
        $(document).on('click', '.btn-status', function() {
            const id = $(this).data('id');
            const currentStatus = $(this).data('status');

            // Set form values
            $('#status_id').val(id);
            $('#new_status').val(currentStatus);
            $('#status_catatan').val('');

            // Show modal
            $('#changeStatusModal').modal('show');
        });

        $('#form-change-status').submit(function(e) {
            e.preventDefault();

            const id = $('#status_id').val();
            const url = "{{ route('penganggaran.update-status', ':id') }}".replace(':id', id);
            const formData = $(this).serialize();

            // Debug: lihat data yang akan dikirim
            console.log('Data yang dikirim:', formData);

            // // Validasi client-side
            // if ($('#new_status').val() === 'reject' && !$('#status_catatan').val()) {
            //     Swal.fire({
            //         icon: 'error',
            //         title: 'Catatan diperlukan',
            //         text: 'Harap isi catatan untuk status Reject'
            //     });
            //     return;
            // }

            Swal.fire({
                title: 'Memperbarui Status',
                html: 'Sedang memproses...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                success: function(response) {
                    $('#changeStatusModal').modal('hide');
                    $('#kaskeluar-table').DataTable().ajax.reload(null, false);

                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: response.message || 'Status berhasil diperbarui',
                        timer: 1500,
                        showConfirmButton: false
                    });
                },
                error: function(xhr) {
                    let errorMsg = xhr.responseJSON?.message || 'Terjadi kesalahan';
                    if (xhr.status === 422) {
                        errorMsg = Object.values(xhr.responseJSON.errors).join('<br>');
                    }

                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        html: errorMsg
                    });
                }
            });
        });
    </script>
</body>

</html>
