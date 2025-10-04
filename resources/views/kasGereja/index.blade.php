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

        /* Error message styling */
        .error-message {
            color: #ea5455;
            font-size: 0.85rem;
            margin-top: 0.25rem;
        }

        /* Success alert */
        .alert-success {
            background-color: #d1e7dd;
            color: #0f5132;
            border-color: #badbcc;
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
                        <h4 class="py-3 mb-4"><span class="text-muted fw-light">Dashboard/</span> Sumber Dana</h4>

                        <!-- Alert Section -->
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <strong>Sukses!</strong> {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong>Error!</strong> Terdapat masalah dengan input Anda.
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        <!-- DataTable with Buttons -->
                        <div class="card">
                            <div class="card-datatable table-responsive pt-0">
                                <table class="datatables-basic table" id="bidang-table">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama</th>
                                            <th>Total Dana</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Data akan diisi oleh DataTables -->
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Modal to add new record -->
                        <div class="offcanvas offcanvas-end" id="add-new-record">
                            <div class="offcanvas-header border-bottom">
                                <h5 class="offcanvas-title">Tambah Sumber Dana</h5>
                                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                                    aria-label="Close"></button>
                            </div>
                            <div class="offcanvas-body flex-grow-1">
                                <form class="add-new-record pt-0 row g-2" id="form-add-new-record">
                                    @csrf

                                    <!-- Nama Program -->
                                    <div class="col-sm-12">
                                        <label class="form-label">Sumber Dana <span class="text-danger">*</span></label>
                                        <div class="input-group input-group-merge">
                                            <span class="input-group-text"><i class="ti ti-calendar-event"></i></span>
                                            <input type="text" name="nama" class="form-control" placeholder="Nama"
                                                required maxlength="255">
                                        </div>
                                        <div class="error-message" id="nama-error"></div>
                                    </div>

                                    <!-- Total Dana -->
                                    <div class="col-sm-12">
                                        <label class="form-label">Total Dana <span class="text-danger">*</span></label>
                                        <div class="input-group input-group-merge">
                                            <span class="input-group-text"><i class="ti ti-calendar-event"></i></span>
                                            <input type="number" name="deskripsi" class="form-control"
                                                placeholder="Total Dana" required min="0" step="0.01">
                                        </div>
                                        <div class="error-message" id="deskripsi-error"></div>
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
                        <div class="offcanvas offcanvas-end" id="edit-record">
                            <div class="offcanvas-header border-bottom">
                                <h5 class="offcanvas-title">Edit Bidang</h5>
                                <button type="button" class="btn-close text-reset"
                                    data-bs-dismiss="offcanvas"></button>
                            </div>
                            <div class="offcanvas-body flex-grow-1">
                                <form id="form-edit-record" class="edit-record pt-0 row g-2">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" id="edit_id" name="id">

                                    <!-- Nama -->
                                    <div class="col-sm-12">
                                        <label class="form-label">Nama <span class="text-danger">*</span></label>
                                        <input type="text" id="edit_nama" name="nama" class="form-control"
                                            required maxlength="255">
                                        <div class="error-message" id="edit-nama-error"></div>
                                    </div>

                                    <!-- Deskripsi -->
                                    <div class="col-sm-12">
                                        <label class="form-label">Deskripsi <span class="text-danger">*</span></label>
                                        <textarea id="edit_deskripsi" name="deskripsi" class="form-control" rows="3" required maxlength="500"></textarea>
                                        <div class="error-message" id="edit-deskripsi-error"></div>
                                        <small class="form-text text-muted">Maksimal 500 karakter</small>
                                    </div>

                                    <!-- Tombol -->
                                    <div class="col-sm-12 mt-3">
                                        <button type="submit" class="btn btn-primary">Update</button>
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
            // Inisialisasi DataTables
            var table = $('#bidang-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('kas-gereja.index') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false,
                        width: '5%'
                    },
                    {
                        data: 'nama',
                        name: 'nama',
                        render: function(data, type, row) {
                            // Escape HTML untuk mencegah XSS
                            return $('<div>').text(data).html();
                        }
                    },
                    {
                        data: 'deskripsi',
                        name: 'deskripsi',
                        render: function(data, type, row) {
                            if (!data) return '-';

                            // Pastikan data berupa angka
                            let number = parseFloat(data);
                            if (isNaN(number)) return $('<div>').text(data).html();

                            // Format menjadi Rp
                            return new Intl.NumberFormat('id-ID', {
                                style: 'currency',
                                currency: 'IDR'
                            }).format(number);
                        }
                    },

                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        width: '15%'
                    }
                ],
                dom: '<"card-header flex-column flex-md-row"<"head-label text-center"><"dt-action-buttons text-end pt-3 pt-md-0"B>><"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
                buttons: [{
                    text: '<i class="ti ti-plus me-sm-1"></i> <span class="d-none d-sm-inline-block">Tambah Sumber Dana</span>',
                    className: 'create-new btn btn-primary',
                    action: function() {
                        $('#form-add-new-record')[0].reset();
                        $('.error-message').empty();
                        $('#add-new-record').offcanvas('show');
                    }
                }],
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data per halaman",
                    zeroRecords: "Tidak ada data yang ditemukan",
                    info: "Menampilkan halaman _PAGE_ dari _PAGES_",
                    infoEmpty: "Tidak ada data tersedia",
                    infoFiltered: "(disaring dari _MAX_ total data)",
                    paginate: {
                        first: "Pertama",
                        last: "Terakhir",
                        next: "Selanjutnya",
                        previous: "Sebelumnya"
                    }
                }
            });

            $('div.head-label').html('<h5 class="card-title mb-0">Sumber Dana</h5>');

            // Handle form tambah data
            $('#form-add-new-record').submit(function(e) {
                e.preventDefault();
                $('.error-message').empty();

                // Show loading
                Swal.fire({
                    title: 'Menyimpan Data',
                    html: 'Sedang memproses data ...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: "{{ route('kas-gereja.store') }}",
                    type: 'POST',
                    data: $(this).serialize(),
                    success: function(response) {
                        $('#add-new-record').offcanvas('hide');
                        table.ajax.reload();

                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: response.message || 'Data berhasil ditambahkan',
                            timer: 2000,
                            showConfirmButton: false,
                            timerProgressBar: true
                        });
                    },
                    error: function(xhr) {
                        Swal.close();

                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;

                            // Tampilkan error di bawah setiap input
                            $.each(errors, function(key, value) {
                                $('#' + key.replace('.', '-') + '-error').html(value[
                                    0]);
                            });

                            Swal.fire({
                                icon: 'error',
                                title: 'Validasi Gagal',
                                text: 'Terdapat kesalahan pada input Anda',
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
                    }
                });
            });

            // Handle klik edit
            $(document).on('click', '.btn-edit', function() {
                var id = $(this).data('id');
                var url = "{{ route('kas-gereja.edit', ':id') }}".replace(':id', id);
                $('.error-message').empty();

                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function(response) {
                        if (response.success) {
                            $('#edit_id').val(response.data.id);
                            $('#edit_nama').val(response.data.nama);
                            $('#edit_deskripsi').val(response.data.deskripsi);
                            $('#edit-record').offcanvas('show');
                        } else {
                            Swal.fire('Error!', response.message || 'Gagal memuat data',
                                'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error!', 'Gagal memuat data ', 'error');
                    }
                });
            });

            // Handle form edit
            $('#form-edit-record').submit(function(e) {
                e.preventDefault();
                var id = $('#edit_id').val();
                var url = "{{ route('kas-gereja.update', ':id') }}".replace(':id', id);
                $('.error-message').empty();

                Swal.fire({
                    title: 'Memperbarui Data',
                    html: 'Sedang memproses...',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: $(this).serialize(),
                    headers: {
                        'X-HTTP-Method-Override': 'PUT'
                    },
                    success: function(response) {
                        $('#edit-record').offcanvas('hide');
                        table.ajax.reload();

                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: response.message || 'Data berhasil diperbarui',
                            timer: 1500,
                            showConfirmButton: false
                        });
                    },
                    error: function(xhr) {
                        Swal.close();

                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;

                            // Tampilkan error di bawah setiap input
                            $.each(errors, function(key, value) {
                                $('#edit-' + key.replace('.', '-') + '-error').html(
                                    value[0]);
                            });

                            Swal.fire({
                                icon: 'error',
                                title: 'Validasi Gagal',
                                text: 'Terdapat kesalahan pada input Anda',
                                confirmButtonText: 'Mengerti'
                            });
                        } else {
                            let errorMsg = xhr.responseJSON?.message || 'Terjadi kesalahan';
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: errorMsg
                            });
                        }
                    }
                });
            });

            // Handle klik hapus
            $(document).on('click', '.btn-delete', function() {
                var id = $(this).data('id');
                var url = "{{ route('kas-gereja.destroy', ':id') }}".replace(':id', id);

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
                                    text: response.message ||
                                        'Data berhasil dihapus',
                                    timer: 1500,
                                    showConfirmButton: false
                                });
                                table.ajax.reload(null, false);
                            },
                            error: function(xhr) {
                                let errorMsg = xhr.responseJSON?.message ||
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
    </script>
</body>

</html>
