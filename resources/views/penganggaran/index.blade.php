<!DOCTYPE html>
<html lang="id" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact" dir="ltr"
    data-theme="theme-default" data-assets-path="../../assets/" data-template="vertical-menu-template">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Penganggaran</title>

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

            .action-buttons {
                flex-wrap: wrap;
                justify-content: center;
            }
        }

        /* Image thumbnail sizing */
        .img-thumbnail {
            max-width: 50px;
            height: auto;
        }

        /* Loading indicator for buttons */
        .spinner-border-sm {
            width: 0.8rem;
            height: 0.8rem;
        }

        /* Styling untuk header card */
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 1.5rem;
        }

        /* Styling untuk button tambah */
        .create-new {
            margin-left: auto;
        }

        /* Status badge colors */
        .badge.bg-secondary {
            background-color: #6c757d !important;
        }

        .badge.bg-primary {
            background-color: #007bff !important;
        }

        .badge.bg-success {
            background-color: #28a745 !important;
        }

        .badge.bg-danger {
            background-color: #dc3545 !important;
        }

        .badge.bg-warning {
            background-color: #ffc107 !important;
            color: #212529 !important;
        }
    </style>

    @include('admin.css')
</head>

<body>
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
                        <h4 class="py-3 mb-4"><span class="text-muted fw-light">Dashboard/</span> Penganggaran</h4>

                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Penganggaran</h5>
                                <button class="btn btn-primary create-new" id="createNewButton">
                                    <i class="ti ti-plus me-sm-1"></i>
                                    <span class="d-none d-sm-inline-block">Tambah Penganggaran</span>
                                </button>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="kaskeluar-table" class="table table-hover" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Nama Program</th>
                                                <th>Nama Bidang</th>
                                                <th>Alokasi Dana</th>
                                                <th>Anggaran</th>
                                                <th>Status</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Data akan diisi oleh DataTables -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal to add new record -->
            <div class="offcanvas offcanvas-end" id="add-new-record">
                <div class="offcanvas-header border-bottom">
                    <h5 class="offcanvas-title" id="exampleModalLabel">Tambah Penganggaran</h5>
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <div class="offcanvas-body flex-grow-1">
                    <form class="add-new-record pt-0 row g-2" id="form-add-new-record" enctype="multipart/form-data">
                        @csrf
                        <!-- Nama Program (Dropdown dari database) -->
                        <div class="col-sm-12">
                            <label class="form-label">Nama Program</label>
                            <select name="nama_program_id" class="form-select" required>
                                <option value="">Pilih Nama Program</option>
                                @foreach ($namaPrograms as $program)
                                    <option value="{{ $program->id }}">{{ $program->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Bidang (Dropdown dari database) -->
                        <div class="col-sm-12">
                            <label class="form-label">Bidang</label>
                            <select name="bidang_id" class="form-select" required>
                                <option value="">Pilih Bidang</option>
                                @foreach ($bidangs as $bidang)
                                    <option value="{{ $bidang->id }}">{{ $bidang->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="kas_gereja_id" class="form-label">Kas Gereja</label>
                            <select class="form-control" id="kas_gereja_id" name="kas_gereja_id" required>
                                <option value="">Pilih Kas Gereja</option>
                                @foreach ($kasGerejas as $kas)
                                    <option value="{{ $kas->id }}">{{ $kas->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="anggaran" class="form-label">Anggaran (Rp)</label>
                            <input type="number" class="form-control" id="anggaran" name="anggaran" required>
                        </div>

                        <div class="d-flex gap-2 justify-content-end">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="offcanvas">Batal</button>
                            <button type="submit" class="btn btn-primary data-submit">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Modal Edit Data -->
            <div class="offcanvas offcanvas-end" tabindex="-1" id="edit-record">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title">Edit Penganggaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body">
                    <form id="form-edit-record">
                        @csrf
                        @method('PUT')
                        <input type="hidden" id="edit_id" name="id">

                        <!-- Nama Program (Dropdown dari database) -->
                        <div class="mb-3">
                            <label class="form-label">Nama Program</label>
                            <select id="edit_nama_program_id" name="nama_program_id" class="form-select" required>
                                <option value="">Pilih Nama Program</option>
                                @foreach ($namaPrograms as $program)
                                    <option value="{{ $program->id }}">{{ $program->nama }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Bidang (Dropdown dari database) -->
                        <div class="mb-3">
                            <label class="form-label">Bidang</label>
                            <select id="edit_bidang_id" name="bidang_id" class="form-select" required>
                                <option value="">Pilih Bidang</option>
                                @foreach ($bidangs as $bidang)
                                    <option value="{{ $bidang->id }}">{{ $bidang->nama }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="edit_alokasi_dana" class="form-label">Alokasi Dana</label>
                            <input type="text" class="form-control" id="edit_alokasi_dana" name="alokasi_dana"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_anggaran" class="form-label">Anggaran (Rp)</label>
                            <input type="number" class="form-control" id="edit_anggaran" name="anggaran" required>
                        </div>

                        <div class="d-flex gap-2 justify-content-end">
                            <button type="button" class="btn btn-secondary"
                                data-bs-dismiss="offcanvas">Batal</button>
                            <button type="submit" class="btn btn-primary data-submit">Update</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Modal Ubah Status -->
            <div class="modal fade" id="changeStatusModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Ubah Status Program</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <form id="form-change-status">
                            @csrf
                            <div class="modal-body">
                                <input type="hidden" id="status_id" name="id">
                                <div class="mb-3">
                                    <label for="new_status" class="form-label">Status Baru</label>
                                    <select class="form-select" id="new_status" name="status" required>
                                        <option value="Pending">Pending</option>
                                        <option value="Dalam Proses">Dalam Proses</option>
                                        <option value="Selesai">Selesai</option>
                                        <option value="Ditolak">Ditolak</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="status_catatan" class="form-label">Catatan (Opsional)</label>
                                    <textarea class="form-control" id="status_catatan" name="catatan" rows="3"></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary"
                                    data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Modal Detail Data -->
            <div class="modal fade" id="detail-record" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Detail Program</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Nama Program</label>
                                <p id="detail_nama_program" class="text-muted">-</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Bidang</label>
                                <p id="detail_bidang" class="text-muted">-</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Alokasi Dana</label>
                                <p id="detail_alokasi_dana" class="text-muted">-</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Anggaran</label>
                                <p id="detail_anggaran" class="text-muted">-</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Status</label>
                                <div>
                                    <span id="detail_status_badge" class="badge status-badge bg-secondary">-</span>
                                </div>
                            </div>
                            <div class="mb-3" id="detail_catatan_container" style="display: none;">
                                <label class="form-label fw-semibold">Catatan</label>
                                <p id="detail_catatan" class="text-muted">-</p>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>

    <script>
        $(document).ready(function() {
            // Setup CSRF token untuk semua AJAX request
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Inisialisasi DataTable
            var table = $('#kaskeluar-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('penganggaran.index') }}",
                    type: "GET",
                    error: function(xhr, error, thrown) {
                        console.error("Error loading data:", error, thrown);
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal Memuat Data',
                            text: 'Terjadi kesalahan saat memuat data penganggaran.'
                        });
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false,
                        width: '5%'
                    },
                    {
                        data: 'nama_program',
                        name: 'nama_program'
                    },
                    {
                        data: 'bidang',
                        name: 'bidang'
                    },
                    {
                        data: 'kas_gereja',
                        name: 'kasGereja.nama'
                    },
                    {
                        data: 'anggaran',
                        name: 'anggaran',
                        width: '20%',
                        render: function(data) {
                            return formatRupiah(data || 0);
                        }
                    },
                    {
                        data: 'status',
                        name: 'status',
                        width: '15%',
                        render: function(data) {
                            return renderStatusBadge(data);
                        }
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        width: '15%',
                        render: function(data, type, row) {
                            return renderActionButtons(row);
                        }
                    }
                ],
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data per halaman",
                    info: "Menampilkan _START_ hingga _END_ dari _TOTAL_ data",
                    infoEmpty: "Menampilkan 0 hingga 0 dari 0 data",
                    infoFiltered: "(disaring dari _MAX_ total data)",
                    zeroRecords: "Tidak ada data yang ditemukan",
                    paginate: {
                        first: "Pertama",
                        last: "Terakhir",
                        next: "Selanjutnya",
                        previous: "Sebelumnya"
                    }
                },
                dom: '<"card-header flex-column flex-md-row"<"head-label text-center"><"dt-action-buttons text-end pt-3 pt-md-0"B>><"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
                // buttons: [{
                //     text: '<i class="ti ti-plus me-sm-1"></i> <span class="d-none d-sm-inline-block">Tambah Kegiatan</span>',
                //     className: 'create-new btn btn-primary',
                //     action: function() {
                //         $('#form-add-new-record')[0].reset();
                //         $('#add-new-record').offcanvas('show');
                //     }
                // }],
            });

            // Event handler untuk tombol tambah data manual
            $('#createNewButton').on('click', function() {
                $('#form-add-new-record')[0].reset();
                $('#add-new-record').offcanvas('show');
            });

            // Fungsi untuk merender badge status
            function renderStatusBadge(status) {
                let badgeClass = 'bg-secondary';

                switch (status) {
                    case 'Dalam Proses':
                        badgeClass = 'bg-primary';
                        break;
                    case 'Selesai':
                        badgeClass = 'bg-success';
                        break;
                    case 'Ditolak':
                        badgeClass = 'bg-danger';
                        break;
                    case 'Pending':
                    default:
                        badgeClass = 'bg-warning';
                }

                return `<span class="badge ${badgeClass} status-badge">${status}</span>`;
            }

            // Fungsi untuk merender tombol aksi
            function renderActionButtons(row) {
                let buttons = `
                    <div class="d-flex gap-1 action-buttons">
                        <button class="btn btn-sm btn-icon btn-outline-primary edit-record" data-id="${row.id}" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button class="btn btn-sm btn-icon btn-outline-info show-record" data-id="${row.id}" title="Lihat Detail">
                            <i class="bi bi-eye"></i>
                        </button>
                `;

                // Hanya tampilkan tombol status jika status adalah 'Pending'
                if (row.status === 'Pending') {
                    buttons += `
                        <button class="btn btn-sm btn-icon btn-outline-warning btn-status" data-id="${row.id}" data-status="${row.status}" title="Ubah Status">
                            <i class="bi bi-arrow-repeat"></i>
                        </button>
                    `;
                }

                buttons += `
                        <button class="btn btn-sm btn-icon btn-outline-danger delete-record" data-id="${row.id}" title="Hapus">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                `;

                return buttons;
            }

            // Fungsi untuk memformat angka ke format Rupiah
            function formatRupiah(angka) {
                if (!angka) return 'Rp 0';

                return new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    minimumFractionDigits: 0
                }).format(angka);
            }

            // Event handler untuk form tambah data
            $('#form-add-new-record').submit(function(e) {
                e.preventDefault();

                // Validasi form
                if (!$(this).valid()) return;

                var formData = new FormData(this);
                submitFormData("{{ route('penganggaran.store') }}", 'POST', formData,
                    'Menyimpan Data', 'Penganggaran Program berhasil ditambahkan');
            });

            // Event handler untuk tombol edit
            $(document).on('click', '.edit-record', function() {
                var id = $(this).data('id');
                var url = "{{ route('penganggaran.edit', ':id') }}".replace(':id', id);

                // Tampilkan loading
                Swal.fire({
                    title: 'Memuat Data',
                    html: 'Sedang memuat data program...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function(response) {
                        Swal.close();

                        if (response.success) {
                            // Isi form dengan data dari response
                            $('#edit_id').val(response.data.id);
                            $('#edit_nama_program_id').val(response.data.nama_program_id);
                            $('#edit_bidang_id').val(response.data.bidang_id);
                            $('#kas_gereja_id').val(data.kas_gereja_id);
                            $('#edit_anggaran').val(response.data.anggaran);

                            // Tampilkan offcanvas edit
                            $('#edit-record').offcanvas('show');
                        } else {
                            Swal.fire('Error!', response.message || 'Gagal memuat data',
                                'error');
                        }
                    },
                    error: function(xhr) {
                        Swal.close();
                        Swal.fire('Error!', 'Terjadi kesalahan saat memuat data program',
                            'error');
                    }
                });
            });

            // Event handler untuk form edit
            $('#form-edit-record').submit(function(e) {
                e.preventDefault();

                // Validasi form
                if (!$(this).valid()) return;

                var id = $('#edit_id').val();
                var url = "{{ route('penganggaran.update', ':id') }}".replace(':id', id);
                var formData = new FormData(this);

                submitFormData(url, 'POST', formData,
                    'Memperbarui Data', 'Data program berhasil diperbarui');
            });

            // Event handler untuk tombol hapus
            $(document).on('click', '.delete-record', function() {
                var id = $(this).data('id');
                var url = "{{ route('penganggaran.destroy', ':id') }}".replace(':id', id);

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

            // Event handler untuk tombol lihat detail
            $(document).on('click', '.show-record', function() {
                var id = $(this).data('id');
                var url = "{{ route('penganggaran.show', ':id') }}".replace(':id', id);

                // Tampilkan loading
                Swal.fire({
                    title: 'Memuat Detail',
                    html: 'Sedang memuat detail program...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function(response) {
                        Swal.close();

                        if (response.success) {
                            const data = response.data;

                            // Isi modal detail dengan data
                            // Isi modal detail dengan data
                            $('#detail_nama_program').text(data.nama_program || '-');
                            $('#detail_bidang').text(data.nama_bidang ||
                                '-'); // Perbaiki ID ini
                            $('#detail_alokasi_dana').text(data.alokasi_dana || '-');
                            $('#detail_anggaran').text(formatRupiah(data.anggaran) || '-');

                            // Set status badge
                            const statusBadge = $('#detail_status_badge');
                            statusBadge.text(data.status || '-');
                            statusBadge.removeClass(
                                'bg-success bg-danger bg-warning bg-primary bg-secondary');

                            switch (data.status) {
                                case 'Dalam Proses':
                                    statusBadge.addClass('bg-primary');
                                    break;
                                case 'Selesai':
                                    statusBadge.addClass('bg-success');
                                    break;
                                case 'Ditolak':
                                    statusBadge.addClass('bg-danger');
                                    break;
                                case 'Pending':
                                    statusBadge.addClass('bg-warning');
                                    break;
                                default:
                                    statusBadge.addClass('bg-secondary');
                            }

                            // Tampilkan catatan jika ada
                            if (data.catatan) {
                                $('#detail_catatan').text(data.catatan);
                                $('#detail_catatan_container').show();
                            } else {
                                $('#detail_catatan_container').hide();
                            }

                            // Tampilkan modal
                            $('#detail-record').modal('show');
                        } else {
                            Swal.fire('Error!', response.message || 'Gagal memuat detail',
                                'error');
                        }
                    },
                    error: function(xhr) {
                        Swal.close();
                        Swal.fire('Error!', 'Terjadi kesalahan saat memuat detail program',
                            'error');
                    }
                });
            });

            // Event handler untuk tombol ubah status
            $(document).on('click', '.btn-status', function() {
                const id = $(this).data('id');
                const currentStatus = $(this).data('status');

                // Set nilai form
                $('#status_id').val(id);
                $('#new_status').val(currentStatus);
                $('#status_catatan').val('');

                // Tampilkan modal
                $('#changeStatusModal').modal('show');
            });

            // Event handler untuk form ubah status
            $('#form-change-status').submit(function(e) {
                e.preventDefault();

                const id = $('#status_id').val();
                const url = "{{ route('penganggaran.update-status', ':id') }}".replace(':id', id);
                const formData = new FormData(this);

                submitFormData(url, 'POST', formData,
                    'Memperbarui Status', 'Status program berhasil diperbarui');
            });

            // Fungsi bantuan untuk mengirim data form
            function submitFormData(url, method, formData, loadingMessage, successMessage) {
                // Tampilkan loading
                let swalInstance = Swal.fire({
                    title: loadingMessage,
                    html: 'Sedang memproses...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Nonaktifkan tombol submit
                $('.data-submit').prop('disabled', true)
                    .html(
                        '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Memproses...'
                    );

                $.ajax({
                    url: url,
                    type: method,
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        // Tutup modal/offcanvas
                        $('#add-new-record, #edit-record').offcanvas('hide');
                        $('#changeStatusModal').modal('hide');

                        // Reload tabel
                        table.ajax.reload();

                        // Tampilkan pesan sukses
                        swalInstance.close();
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: response.message || successMessage,
                            timer: 2000,
                            showConfirmButton: false,
                            timerProgressBar: true
                        });
                    },
                    error: function(xhr) {
                        // Tutup loading
                        swalInstance.close();

                        let errorMsg = 'Terjadi kesalahan. Silakan coba lagi.';

                        if (xhr.status === 422) {
                            // Validasi error
                            let errors = xhr.responseJSON.errors;
                            errorMsg = Object.values(errors).map(msg =>
                                `<div>• ${msg}</div>`).join('');

                            Swal.fire({
                                icon: 'error',
                                title: 'Validasi Gagal',
                                html: `<div class="text-start">${errorMsg}</div>`,
                                confirmButtonText: 'Mengerti'
                            });
                        } else if (xhr.responseJSON?.message) {
                            // Error dengan pesan khusus
                            errorMsg = xhr.responseJSON.message;
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: errorMsg,
                                confirmButtonText: 'Mengerti'
                            });
                        } else if (xhr.status === 419) {
                            // CSRF token mismatch
                            Swal.fire({
                                icon: 'error',
                                title: 'Session Expired',
                                text: 'Halaman akan dimuat ulang untuk memperbarui token keamanan.',
                                confirmButtonText: 'Mengerti'
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            // Error umum
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: errorMsg,
                                confirmButtonText: 'Mengerti'
                            });
                        }
                    },
                    complete: function() {
                        // Aktifkan kembali tombol submit
                        $('.data-submit').prop('disabled', false).html('Simpan');
                    }
                });
            }

            // Inisialisasi validasi form
            $.validator.setDefaults({
                errorClass: "is-invalid",
                validClass: "is-valid",
                errorElement: "div",
                errorPlacement: function(error, element) {
                    error.addClass("invalid-feedback");
                    element.after(error);
                },
                highlight: function(element, errorClass, validClass) {
                    $(element).addClass(errorClass).removeClass(validClass);
                },
                unhighlight: function(element, errorClass, validClass) {
                    $(element).removeClass(errorClass).addClass(validClass);
                }
            });

            // Tambahkan validasi untuk form tambah data
            $('#form-add-new-record').validate({
                rules: {
                    nama_program_id: {
                        required: true
                    },
                    bidang_id: {
                        required: true
                    },
                    alokasi_dana: {
                        required: true
                    },
                    anggaran: {
                        required: true,
                        number: true,
                        min: 0
                    }
                },
                messages: {
                    nama_program_id: {
                        required: "Nama program harus dipilih"
                    },
                    bidang_id: {
                        required: "Bidang harus dipilih"
                    },
                    alokasi_dana: {
                        required: "Alokasi dana harus diisi"
                    },
                    anggaran: {
                        required: "Anggaran harus diisi",
                        number: "Anggaran harus berupa angka",
                        min: "Anggaran tidak boleh negatif"
                    }
                }
            });

            // Tambahkan validasi untuk form edit data
            $('#form-edit-record').validate({
                rules: {
                    nama_program_id: {
                        required: true
                    },
                    bidang_id: {
                        required: true
                    },
                    alokasi_dana: {
                        required: true
                    },
                    anggaran: {
                        required: true,
                        number: true,
                        min: 0
                    }
                },
                messages: {
                    nama_program_id: {
                        required: "Nama program harus dipilih"
                    },
                    bidang_id: {
                        required: "Bidang harus dipilih"
                    },
                    alokasi_dana: {
                        required: "Alokasi dana harus diisi"
                    },
                    anggaran: {
                        required: "Anggaran harus diisi",
                        number: "Anggaran harus berupa angka",
                        min: "Anggaran tidak boleh negatif"
                    }
                }
            });

            // Tambahkan validasi untuk form ubah status
            $('#form-change-status').validate({
                rules: {
                    status: {
                        required: true
                    }
                },
                messages: {
                    status: {
                        required: "Status harus dipilih"
                    }
                }
            });
        });
    </script>
</body>

</html>
