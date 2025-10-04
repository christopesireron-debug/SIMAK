<!doctype html>
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact" dir="ltr"
    data-theme="theme-default" data-assets-path="../../assets/" data-template="vertical-menu-template">
<meta name="csrf-token" content="{{ csrf_token() }}">

<head>
    <style>
        #show_rincian_table {
            font-size: 0.875rem;
        }

        #show_rincian_table th {
            background-color: #f8f9fa;
            font-weight: 600;
        }

        #show_no_rincian {
            background-color: #f8f9fa;
            border-radius: 0.5rem;
        }

        .card-title {
            font-size: 0.875rem;
            font-weight: 600;
        }

        .form-label.small {
            font-size: 0.75rem;
            margin-bottom: 0.25rem;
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
                        <h4 class="py-3 mb-4"><span class="text-muted fw-light">Dashboard/</span>Realisasi</h4>

                        <!-- DataTable with Buttons -->
                        <div class="card">
                            <div class="card-datatable table-responsive pt-0">
                                <table class="datatables-basic table" id="kaskeluar-table">
                                    <thead>
                                        <tr>
                                            <th></th>
                                            <th>No</th>
                                            <th>Nama Program</th>
                                            <th>Bidang</th>
                                            <th>Dana Kegiatan</th>
                                            <th>Dana Realisasi</th>
                                            <th>Dana Sisa</th>
                                            {{-- <th>Nama Kegiatan</th>
                                            {{-- <th>Tanggal</th>
                                            <th>Keterangan</th>
                                            <th>Deskripsi</th> --}}
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>

                        @include('penganggarandanRealisasi.penganggaran-realisasi-add')
                        @include('penganggarandanRealisasi.penganggaran-realisasi-edit')
                        <!-- Modal to add new record -->

                        <!--/ DataTable with Buttons -->

                        <!-- Show Detail Modal -->
                        <div class="modal fade" id="showDetailModal" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content">
                                    <!-- Modal Header -->
                                    <div class="modal-header">
                                        <h5 class="modal-title">Detail Realisasi</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>

                                    <!-- Modal Body -->
                                    <div class="modal-body">
                                        <div class="row g-3">
                                            <!-- Program Info -->
                                            <div class="col-md-6">
                                                <div class="card border-0 shadow-sm">
                                                    <div class="card-body">
                                                        <h6 class="card-title text-muted mb-3">Informasi Program</h6>
                                                        <div class="col-12 mb-2">
                                                            <label class="text-muted small mb-1">Nama Program</label>
                                                            <p class="mb-0 fw-semibold text-dark"
                                                                id="show_nama_program">-</p>
                                                        </div>
                                                        <div class="col-12 mb-2">
                                                            <label class="text-muted small mb-1">Bidang</label>
                                                            <p class="mb-0 fw-semibold text-dark" id="show_nama_bidang">
                                                                -</p>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label small text-muted">Nama
                                                                Kegiatan</label>
                                                            <div class="fw-semibold" id="show_nama_kegiatan">-</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Date & Status -->
                                            <div class="col-md-6">
                                                <div class="card border-0 shadow-sm">
                                                    <div class="card-body">
                                                        <h6 class="card-title text-muted mb-3">Status</h6>
                                                        <div class="mb-3">
                                                            <label class="form-label small text-muted">Tanggal</label>
                                                            <div class="fw-semibold" id="show_tanggal">-</div>
                                                        </div>
                                                        <div>
                                                            <label class="form-label small text-muted">Status</label>
                                                            <div id="show_status">
                                                                <span class="badge bg-secondary">-</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Budget Info -->
                                            <div class="col-12">
                                                <div class="card border-0 shadow-sm">
                                                    <div class="card-body">
                                                        <h6 class="card-title text-muted mb-3">Informasi Anggaran</h6>
                                                        <div class="row">
                                                            <div class="col-md-4 mb-3">
                                                                <label class="form-label small text-muted">Dana
                                                                    Kegiatan</label>
                                                                <div class="fw-semibold" id="show_dana_kegiatan">-</div>
                                                            </div>
                                                            <div class="col-md-4 mb-3">
                                                                <label class="form-label small text-muted">Dana
                                                                    Realisasi</label>
                                                                <div class="fw-semibold" id="show_dana_realisasi">-
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4 mb-3">
                                                                <label class="form-label small text-muted">Dana
                                                                    Sisa</label>
                                                                <div class="fw-semibold" id="show_dana_sisa">-</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Rincian Pengeluaran -->
                                            <div class="col-12">
                                                <div class="card border-0 shadow-sm">
                                                    <div class="card-body">
                                                        <h6
                                                            class="card-title text-muted mb-3 d-flex justify-content-between align-items-center">
                                                            <span>Rincian Pengeluaran</span>
                                                            <span class="badge bg-primary"
                                                                id="show_total_rincian">Total: Rp 0</span>
                                                        </h6>
                                                        <div class="table-responsive">
                                                            <table class="table table-sm table-hover"
                                                                id="show_rincian_table">
                                                                <thead>
                                                                    <tr>
                                                                        <th width="60%">Keterangan</th>
                                                                        <th width="30%">Jumlah</th>
                                                                        <th width="10%"></th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody id="show_rincian_body">
                                                                    <!-- Data rincian akan diisi oleh JavaScript -->
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                        <div id="show_no_rincian" class="text-center py-4 text-muted">
                                                            <i class="ti ti-receipt-off fs-5"></i>
                                                            <p class="mt-2 mb-0">Tidak ada rincian pengeluaran</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Additional Info -->
                                            <div class="col-12">
                                                <div class="card border-0 shadow-sm">
                                                    <div class="card-body">
                                                        <h6 class="card-title text-muted mb-3">Informasi Tambahan</h6>
                                                        <div class="mb-3">
                                                            <label
                                                                class="form-label small text-muted">Keterangan</label>
                                                            <div class="fw-semibold" id="show_keterangan">-</div>
                                                        </div>
                                                        <div>
                                                            <label
                                                                class="form-label small text-muted">Deskripsi</label>
                                                            <div class="fw-semibold" id="show_deskripsi">-</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- File Info -->
                                            <div class="col-12">
                                                <div class="card border-0 shadow-sm">
                                                    <div class="card-body">
                                                        <h6 class="card-title text-muted mb-3">File Dokumen</h6>
                                                        <div id="show_file_info">
                                                            <span class="text-muted">Tidak ada file</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Modal Footer -->
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-outline-secondary"
                                            data-bs-dismiss="modal">
                                            <i class="ti ti-x me-1"></i> Tutup
                                        </button>
                                    </div>
                                </div>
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
        // Rincian Pengeluaran
        // Tambahkan script ini di bagian bawah halaman atau file JS terpisah
        document.addEventListener('DOMContentLoaded', function() {
            let rincianCounter = 0;
            const rincianContainer = document.getElementById('rincian-container');
            const btnAddRincian = document.getElementById('btn-add-rincian');
            const totalRincianElement = document.getElementById('total-rincian');
            const danaKegiatanInput = document.getElementById('dana_kegiatan');
            const danaSisaInput = document.getElementById('dana_sisa');

            // Fungsi untuk menambah rincian
            btnAddRincian.addEventListener('click', function() {
                rincianCounter++;
                const rincianHtml = `
            <div class="card mb-2 rincian-item" data-index="${rincianCounter}">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">Keterangan</label>
                            <input type="text" name="rincian[${rincianCounter}][keterangan]"
                                   class="form-control" placeholder="Keterangan pengeluaran" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Jumlah (Rp)</label>
                            <input type="number" name="rincian[${rincianCounter}][jumlah]"
                                   class="form-control rincian-jumlah" placeholder="0" min="0" step="0.01" required>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="button" class="btn btn-danger btn-sm remove-rincian">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
                rincianContainer.insertAdjacentHTML('beforeend', rincianHtml);

                // Tambahkan event listener untuk input jumlah
                const jumlahInput = document.querySelector(
                    `.rincian-item[data-index="${rincianCounter}"] .rincian-jumlah`);
                jumlahInput.addEventListener('input', calculateTotals);
            });

            // Fungsi untuk menghapus rincian
            rincianContainer.addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-rincian') || e.target.closest('.remove-rincian')) {
                    const rincianItem = e.target.closest('.rincian-item');
                    rincianItem.remove();
                    calculateTotals();
                }
            });

            // Fungsi untuk menghitung total
            function calculateTotals() {
                let total = 0;
                const jumlahInputs = document.querySelectorAll('.rincian-jumlah');

                jumlahInputs.forEach(input => {
                    total += parseFloat(input.value) || 0;
                });

                totalRincianElement.textContent = `Rp ${total.toLocaleString('id-ID')}`;

                // Hitung dana sisa
                const danaKegiatan = parseFloat(danaKegiatanInput.value) || 0;
                const danaSisa = danaKegiatan - total;
                danaSisaInput.value = danaSisa.toFixed(2);

                // Otomatis isi dana_realisasi dengan total rincian
                document.getElementById('dana_realisasi').value = total.toFixed(2);
            }

            // Event listener untuk perubahan dana kegiatan
            danaKegiatanInput.addEventListener('input', calculateTotals);
        });


        $(document).ready(function() {
            var table = $('#kaskeluar-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('penganggaran-realisasi.index') }}",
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
                        data: 'nama_program',
                        name: 'nama_program'
                    },
                    {
                        data: 'bidang',
                        name: 'bidang'
                    },
                    // {
                    //     data: 'nama_kegiatan',
                    //     name: 'nama_kegiatan'
                    // },
                    {
                        data: 'dana_kegiatan',
                        name: 'dana_kegiatan'
                    },
                    {
                        data: 'dana_realisasi',
                        name: 'dana_realisasi'
                    },
                    {
                        data: 'dana_sisa',
                        name: 'dana_sisa'
                    },
                    // {
                    //     data: 'tanggal',
                    //     name: 'tanggal'
                    // },
                    // {
                    //     data: 'keterangan',
                    //     name: 'keterangan'
                    // },
                    // {
                    //     data: 'deskripsi',
                    //     name: 'deskripsi'
                    // },
                    {
                        data: 'status',
                        name: 'status',
                        render: function(data, type, row) {
                            const statusMap = {
                                'Approve': {
                                    text: 'Disetujui',
                                    class: 'success'
                                },
                                'Pending': {
                                    text: 'Pending',
                                    class: 'warning'
                                }
                            };

                            const status = statusMap[data] || {
                                text: data,
                                class: 'secondary'
                            };

                            return `<span class="badge bg-label-${status.class}">${status.text}</span>`;
                        }
                    }, {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            let statusButtons = '';
                            if (row.status === 'pending' && row.is_admin) {
                                statusButtons = `
                <div class="btn-group" role="group">
                    <button type="button"
                            class="btn btn-sm btn-icon btn-success approve-btn"
                            data-id="${row.id}"
                            data-status="approved"
                            title="Setujui">
                        <i class="ti ti-check"></i>
                    </button>
                    <button type="button"
                            class="btn btn-sm btn-icon btn-danger reject-btn"
                            data-id="${row.id}"
                            data-status="rejected"
                            title="Tolak">
                        <i class="ti ti-x"></i>
                    </button>
                </div>`;
                            }

                            return `
            <div class="d-inline-flex gap-1">
                <a href="javascript:;"
                   class="btn btn-sm btn-icon btn-info show-record"
                   data-id="${row.id}"
                   title="Detail">
                    <i class="ti ti-eye"></i>
                </a>
                <a href="javascript:;"
                   class="btn btn-sm btn-icon btn-primary edit-record"
                   data-id="${row.id}"
                   title="Edit">
                    <i class="ti ti-edit"></i>
                </a>
                <a href="javascript:;"
                   class="btn btn-sm btn-icon btn-danger delete-record"
                   data-id="${row.id}"
                   title="Hapus">
                    <i class="ti ti-trash"></i>
                </a>
                ${statusButtons}
            </div>
        `;
                        }
                    }
                ],
                dom: '<"card-header flex-column flex-md-row"<"head-label text-center"><"dt-action-buttons text-end pt-3 pt-md-0"B>><"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
                buttons: [{
                    text: '<i class="ti ti-plus me-sm-1"></i> <span class="d-none d-sm-inline-block">Tambah Realisasi</span>',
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

            $('div.head-label').html('<h5 class="card-title mb-0">Realisasi</h5>');

            // store
            $('#form-add-new-record').submit(function(e) {
                e.preventDefault();
                var formData = new FormData(this);

                // Show loading SweetAlert
                let swalInstance = Swal.fire({
                    title: 'Menyimpan Data',
                    html: 'Sedang memproses Penganggaran...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: "{{ route('penganggaran-realisasi.store') }}",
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
                var url = "{{ route('penganggaran-realisasi.destroy', ':id') }}".replace(':id', id);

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

        // FUNGSI calculateEditTotals DIPINDAHKAN KE LUAR SCOPE DOMContentLoaded
        // Fungsi untuk menghitung total pada modal edit
        function calculateEditTotals() {
            let total = 0;
            $('#edit_rincian_container .rincian-jumlah').each(function() {
                total += parseFloat($(this).val()) || 0;
            });

            $('#edit_total_rincian').text('Rp ' + total.toLocaleString('id-ID'));

            // Hitung dana sisa
            const danaKegiatan = parseFloat($('#edit_dana_kegiatan').val()) || 0;
            const danaSisa = danaKegiatan - total;

            $('#edit_dana_realisasi').val(total);
            $('#edit_dana_sisa').val(danaSisa);
        }

        // Edit record handler
        document.addEventListener('DOMContentLoaded', function() {
            // Fungsi untuk menambah rincian pada modal edit
            $('#edit_btn_add_rincian').on('click', function() {
                const index = Date.now();
                const rincianHtml = `
            <div class="card mb-2 rincian-item" data-index="${index}">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <label class="form-label">Keterangan</label>
                            <input type="text" name="rincian[${index}][keterangan]"
                                   class="form-control" placeholder="Keterangan pengeluaran" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Jumlah (Rp)</label>
                            <input type="number" name="rincian[${index}][jumlah]"
                                   class="form-control rincian-jumlah" placeholder="0" min="0" step="0.01" required>
                        </div>
                        <div class="col-md-1 d-flex align-items-end">
                            <button type="button" class="btn btn-danger btn-sm remove-rincian">
                                <i class="ti ti-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
                $('#edit_rincian_container').append(rincianHtml);

                // Tambahkan event listener untuk input jumlah
                $(`[name="rincian[${index}][jumlah]"]`).on('input', calculateEditTotals);
            });

            // Fungsi untuk menghapus rincian pada modal edit
            $(document).on('click', '#edit_rincian_container .remove-rincian', function() {
                $(this).closest('.rincian-item').remove();
                calculateEditTotals();
            });

            // Event listener untuk perubahan dana kegiatan pada modal edit
            $('#edit_dana_kegiatan').on('input', calculateEditTotals);

            // Fungsi untuk memuat data rincian saat modal edit dibuka
            $(document).on('click', '.edit-record', function() {
                var id = $(this).data('id');
                var url = "{{ route('penganggaran-realisasi.edit', ':id') }}".replace(':id', id);

                // Show loading
                Swal.fire({
                    title: 'Memuat Data',
                    html: 'Sedang memuat data realisasi...',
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
                            // Kosongkan container rincian
                            $('#edit_rincian_container').empty();

                            // Populate form dengan data response
                            $('#edit_id').val(response.data.id);
                            $('#edit_tanggal').val(response.data.tanggal ? response.data.tanggal
                                .split('T')[0] : '');
                            $('#edit_nama_program_id').val(response.data.nama_program_id);
                            $('#edit_bidang_id').val(response.data.bidang_id);
                            $('#edit_nama_kegiatan').val(response.data.nama_kegiatan);
                            $('#edit_dana_kegiatan').val(response.data.dana_kegiatan);
                            $('#edit_dana_realisasi').val(response.data.dana_realisasi);
                            $('#edit_dana_sisa').val(response.data.dana_sisa);
                            $('#edit_keterangan').val(response.data.keterangan);
                            $('#edit_deskripsi').val(response.data.deskripsi);
                            $('#edit_status').val(response.data.status);

                            // Handle rincian pengeluaran dengan benar
                            let rincianData = [];

                            // Cek jika rincian_pengeluaran adalah string JSON
                            if (typeof response.data.rincian_pengeluaran === 'string') {
                                try {
                                    rincianData = JSON.parse(response.data.rincian_pengeluaran);
                                } catch (e) {
                                    console.error('Error parsing rincian_pengeluaran:', e);
                                    rincianData = [];
                                }
                            }
                            // Cek jika rincian_pengeluaran adalah array
                            else if (Array.isArray(response.data.rincian_pengeluaran)) {
                                rincianData = response.data.rincian_pengeluaran;
                            }
                            // Cek jika rincian_pengeluaran adalah objek (bukan array)
                            else if (response.data.rincian_pengeluaran && typeof response.data
                                .rincian_pengeluaran === 'object') {
                                // Konversi objek ke array
                                rincianData = Object.values(response.data.rincian_pengeluaran);
                            }

                            // Populate rincian pengeluaran jika ada
                            if (rincianData && rincianData.length > 0) {
                                rincianData.forEach((item, index) => {
                                    const rincianHtml = `
                                <div class="card mb-2 rincian-item" data-index="${index}">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-8">
                                                <label class="form-label">Keterangan</label>
                                                <input type="text" name="rincian[${index}][keterangan]"
                                                       class="form-control" placeholder="Keterangan pengeluaran"
                                                       value="${item.keterangan || ''}" required>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">Jumlah (Rp)</label>
                                                <input type="number" name="rincian[${index}][jumlah]"
                                                       class="form-control rincian-jumlah" placeholder="0"
                                                       value="${item.jumlah || 0}" min="0" step="0.01" required>
                                            </div>
                                            <div class="col-md-1 d-flex align-items-end">
                                                <button type="button" class="btn btn-danger btn-sm remove-rincian">
                                                    <i class="ti ti-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            `;
                                    $('#edit_rincian_container').append(rincianHtml);

                                    // Tambahkan event listener untuk input jumlah
                                    $(`[name="rincian[${index}][jumlah]"]`).on('input',
                                        calculateEditTotals);
                                });
                            }

                            // Hitung total setelah memuat data
                            calculateEditTotals();

                            // Tampilkan file saat ini jika ada
                            if (response.data.file) {
                                $('#edit_current_file').html(`
                            <small>File saat ini:</small><br>
                            <a href="/storage/file/${response.data.file}" target="_blank" class="btn btn-sm btn-outline-primary mt-1">
                                <i class="ti ti-download"></i> Download File
                            </a>
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" id="remove_file" name="remove_file">
                                <label class="form-check-label" for="remove_file">
                                    Hapus file saat ini
                                </label>
                            </div>
                        `);
                            } else {
                                $('#edit_current_file').html('<small>Tidak ada file</small>');
                            }

                            $('#edit-record').modal('show');
                        } else {
                            Swal.fire('Error', response.message || 'Gagal memuat data',
                                'error');
                        }
                    },
                    error: function(xhr) {
                        Swal.close();
                        Swal.fire('Error', 'Gagal memuat data realisasi', 'error');
                    }
                });
            });
        });



        // Update record handler
        $('#form-edit-record').submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            var id = $('#edit_id').val();
            var url = "{{ route('penganggaran-realisasi.update', ':id') }}".replace(':id', id);

            // Show loading
            Swal.fire({
                title: 'Menyimpan Perubahan',
                html: 'Sedang menyimpan data...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            // Nonaktifkan tombol submit
            $('.data-submit').prop('disabled', true).html('Menyimpan...');

            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    Swal.close();
                    $('.data-submit').prop('disabled', false).html('Update');

                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: response.message,
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            $('#edit-record').modal('hide');
                            $('#kaskeluar-table').DataTable().ajax.reload(null, false);
                        });
                    } else {
                        Swal.fire('Error', response.message, 'error');
                    }
                },
                error: function(xhr) {
                    Swal.close();
                    $('.data-submit').prop('disabled', false).html('Update');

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
                        Swal.fire('Error', 'Terjadi kesalahan saat menyimpan data', 'error');
                    }
                }
            });
        });
        // Approve button handler
        $(document).on('click', '.btn-approve', function() {
            updateStatus($(this).data('id'), 'aprove');
        });

        // Reject button handler
        $(document).on('click', '.btn-reject', function() {
            updateStatus($(this).data('id'), 'reject');
        });

        function updateStatus(id, status) {
            Swal.fire({
                title: 'Konfirmasi',
                text: `Anda yakin ingin ${status === 'aprove' ? 'menyetujui' : 'menolak'} item ini?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/penganggaran-realisasi/${id}/status`,
                        type: 'PATCH',
                        data: {
                            status: status,
                            _token: '{{ csrf_token() }}'
                        },
                        beforeSend: function() {
                            Swal.showLoading();
                        },
                        success: function(response) {
                            $('#kaskeluar-table').DataTable().ajax.reload(null, false);
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: response.message,
                                timer: 1500,
                                showConfirmButton: false
                            });
                        },
                        error: function(xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: xhr.responseJSON?.message || 'Terjadi kesalahan'
                            });
                        }
                    });
                }
            });
        }

        // Show record handler
        $(document).on('click', '.show-record', function() {
            var id = $(this).data('id');
            var url = "{{ route('penganggaran-realisasi.show', ':id') }}".replace(':id', id);

            $.ajax({
                url: url,
                type: 'GET',
                success: function(response) {
                    if (response.success) {
                        // Format currency
                        const formatCurrency = (value) => {
                            return new Intl.NumberFormat('id-ID', {
                                style: 'currency',
                                currency: 'IDR',
                                minimumFractionDigits: 0
                            }).format(value || 0);
                        };

                        // Populate modal
                        $('#show_nama_program').text(response.data.nama_program || '-');
                        $('#show_nama_bidang').text(response.data.bidang || '-');
                        $('#show_nama_kegiatan').text(response.data.nama_kegiatan || '-');
                        $('#show_dana_kegiatan').text(formatCurrency(response.data.dana_kegiatan));
                        $('#show_dana_realisasi').text(formatCurrency(response.data.dana_realisasi));
                        $('#show_dana_sisa').text(formatCurrency(response.data.dana_sisa));
                        $('#show_tanggal').text(response.data.tanggal ? new Date(response.data.tanggal)
                            .toLocaleDateString('id-ID') : '-');
                        $('#show_status').html(
                            `<span class="badge ${getStatusBadgeClass(response.data.status)}">${response.status_text}</span>`
                        );
                        $('#show_keterangan').text(response.data.keterangan || '-');
                        $('#show_deskripsi').text(response.data.deskripsi || '-');

                        // Populate rincian pengeluaran
                        populateRincianPengeluaran(response.data.rincian_pengeluaran);

                        // Populate file info
                        populateFileInfo(response.data.file);

                        // Show modal
                        $('#showDetailModal').modal('show');
                    }
                },
                error: function() {
                    console.error('Gagal memuat data detail');
                }
            });
        });

        // Function to populate rincian pengeluaran
        function populateRincianPengeluaran(rincianData) {
            const tbody = $('#show_rincian_body');
            const noDataElement = $('#show_no_rincian');
            const totalElement = $('#show_total_rincian');

            tbody.empty();

            if (rincianData && rincianData.length > 0) {
                let total = 0;

                rincianData.forEach((item, index) => {
                    const jumlah = parseFloat(item.jumlah) || 0;
                    total += jumlah;

                    const row = `
                <tr>
                    <td>${item.keterangan || '-'}</td>
                    <td>${formatCurrency(jumlah)}</td>
                    <td class="text-end">
                        <span class="badge bg-light text-dark">${index + 1}</span>
                    </td>
                </tr>
            `;
                    tbody.append(row);
                });

                totalElement.text(`Total: ${formatCurrency(total)}`);
                noDataElement.hide();
                $('#show_rincian_table').show();
            } else {
                noDataElement.show();
                $('#show_rincian_table').hide();
                totalElement.text('Total: Rp 0');
            }
        }

        // Function to populate file info
        function populateFileInfo(fileName) {
            const fileInfoElement = $('#show_file_info');

            if (fileName) {
                const fileUrl = "{{ asset('storage/file') }}/" + fileName;
                const fileExtension = fileName.split('.').pop().toLowerCase();
                let fileIcon = 'ti-file';

                // Set icon based on file type
                if (['pdf'].includes(fileExtension)) fileIcon = 'ti-file-type-pdf';
                else if (['doc', 'docx'].includes(fileExtension)) fileIcon = 'ti-file-type-doc';
                else if (['xls', 'xlsx'].includes(fileExtension)) fileIcon = 'ti-file-type-xls';
                else if (['jpg', 'jpeg', 'png', 'gif'].includes(fileExtension)) fileIcon = 'ti-file-type-png';

                fileInfoElement.html(`
            <div class="d-flex align-items-center">
                <i class="ti ${fileIcon} me-2 fs-5 text-primary"></i>
                <div class="flex-grow-1">
                    <div class="fw-semibold">${fileName}</div>
                    <small class="text-muted">${formatFileSize(fileName)}</small>
                </div>
                <a href="${fileUrl}" target="_blank" class="btn btn-sm btn-outline-primary">
                    <i class="ti ti-download me-1"></i>Download
                </a>
            </div>
        `);
            } else {
                fileInfoElement.html('<span class="text-muted">Tidak ada file</span>');
            }
        }

        // Helper function to format file size (dummy function)
        function formatFileSize(fileName) {
            // Ini hanya contoh, Anda mungkin perlu mendapatkan ukuran file yang sebenarnya
            return 'File dokumen';
        }

        // Helper function to format currency
        function formatCurrency(value) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(value || 0);
        }

        // Helper function for status badge class
        function getStatusBadgeClass(status) {
            switch (status.toLowerCase()) {
                case 'approve':
                    return 'bg-success';
                case 'pending':
                    return 'bg-warning';
                case 'reject':
                    return 'bg-danger';
                default:
                    return 'bg-secondary';
            }
        }

        // Helper function for status badge class
        function getStatusBadgeClass(status) {
            const classes = {
                'pending': 'bg-label-warning',
                'approve': 'bg-label-success',
                'reject': 'bg-label-danger'
            };
            return classes[status] || 'bg-label-secondary';
        }
    </script>
</body>

</html>
