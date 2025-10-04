<!doctype html>
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact" dir="ltr"
    data-theme="theme-default" data-assets-path="../../assets/" data-template="vertical-menu-template">

<head>
    <style>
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
                        <h4 class="py-3 mb-4"><span class="text-muted fw-light">Dashboard/</span> Penganggaran dan
                            Realisasi</h4>
                        <div class="row">
                            <!-- Grafik Perencanaan -->
                            <div class="col-md-6 mb-4">
                                <div class="card h-100"
                                    style="border: 1px solid #e0e0e0; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                                    <div class="card-header bg-white py-3" style="border-bottom: 1px solid #e0e0e0;">
                                        <h5 class="mb-0 fw-bold text-dark">Grafik Perencanaan</h5>
                                    </div>
                                    <div class="card-body p-3" style="height: 350px;">
                                        <canvas id="planningChart"></canvas>
                                    </div>
                                </div>
                            </div>

                            <!-- Grafik Monitoring -->
                            <div class="col-md-6 mb-4">
                                <div class="card h-100"
                                    style="border: 1px solid #e0e0e0; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                                    <div class="card-header bg-white py-3" style="border-bottom: 1px solid #e0e0e0;">
                                        <h5 class="mb-0 fw-bold text-dark">Grafik Monitoring</h5>
                                    </div>
                                    <div class="card-body p-3" style="height: 350px;">
                                        <canvas id="monitoringChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- DataTable with Buttons -->
                        <div class="card">
                            <div class="card-datatable table-responsive pt-0">
                                <table class="datatables-basic table" id="kaskeluar-table">
                                    <thead>
                                        <tr>
                                            <th></th>
                                            <th>No</th>
                                            <th>Program</th>
                                            <th>Dana Direncanakan</th>
                                            <th>Dana Terealisasi</th>
                                            <th>Presentasi</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>

                        <!-- Modal to add new record -->
                        <div class="offcanvas offcanvas-end" id="add-new-record">
                            <div class="offcanvas-header border-bottom">
                                <h5 class="offcanvas-title" id="exampleModalLabel">Tambah Kas Keluar Baru</h5>
                                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                                    aria-label="Close"></button>
                            </div>
                            <div class="offcanvas-body flex-grow-1">
                                <form class="add-new-record pt-0 row g-2" id="form-add-new-record"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="col-sm-12">
                                        <label class="form-label" for="nama">Nama</label>
                                        <div class="input-group input-group-merge">
                                            <span class="input-group-text"><i class="ti ti-calendar-event"></i></span>
                                            <input type="text" id="nama_kegiatan" class="form-control" name="nama"
                                                placeholder="Nama" required />
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <label class="form-label" for="narasumber">Keterangan</label>
                                        <div class="input-group input-group-merge">
                                            <span class="input-group-text"><i class="ti ti-user"></i></span>
                                            <input type="text" id="narasumber" name="keterangan" class="form-control"
                                                placeholder="Keterangan" required />
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <label class="form-label" for="tanggal">Tanggal</label>
                                        <div class="input-group input-group-merge">
                                            <span class="input-group-text"><i class="ti ti-calendar"></i></span>
                                            <input type="date" class="form-control" id="tanggal" name="tanggal"
                                                required />
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <label class="form-label" for="tanggal">Jumlah</label>
                                        <div class="input-group input-group-merge">
                                            <input type="number" class="form-control" id="jumlah" name="jumlah"
                                                required />
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <label class="form-label" for="file">Bukti</label>
                                        <div class="input-group input-group-merge">
                                            <span class="input-group-text"><i class="ti ti-photo"></i></span>
                                            <input type="file" id="file" name="file" class="form-control"
                                                accept="image/*" />
                                        </div>
                                        <div class="form-text">Upload foto Bukti</div>
                                    </div>
                                    <div class="col-sm-12">
                                        <label class="form-label" for="status">Status</label>
                                        <div class="input-group input-group-merge">
                                            <span class="input-group-text"><i class="ti ti-info-circle"></i></span>
                                            <select id="status" name="status" class="form-select" required>
                                                <option value="pending" selected>Pending</option>
                                                <option value="paid">Paid</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 mt-3">
                                        <button type="submit"
                                            class="btn btn-primary data-submit me-sm-3 me-1">Simpan</button>
                                        <button type="reset" class="btn btn-outline-secondary"
                                            data-bs-dismiss="offcanvas">Batal</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <!--/ DataTable with Buttons -->

                        <!-- Add Edit Modal -->
                        <div class="offcanvas offcanvas-end" id="edit-record">
                            <div class="offcanvas-header border-bottom">
                                <h5 class="offcanvas-title" id="editModalLabel">Edit Kas Keluar</h5>
                                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                                    aria-label="Close"></button>
                            </div>
                            <div class="offcanvas-body flex-grow-1">
                                <form class="edit-record pt-0 row g-2" id="form-edit-record"
                                    enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" id="edit_id" name="id">

                                    <div class="col-sm-12">
                                        <label class="form-label" for="edit_nama_kegiatan">Nama</label>
                                        <div class="input-group input-group-merge">
                                            <span class="input-group-text"><i class="ti ti-calendar-event"></i></span>
                                            <input type="text" id="edit_nama" class="form-control" name="nama"
                                                required />
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <label class="form-label" for="edit_narasumber">Keterangan</label>
                                        <div class="input-group input-group-merge">
                                            <span class="input-group-text"><i class="ti ti-user"></i></span>
                                            <input type="text" id="edit_keterangan" name="keterangan"
                                                class="form-control" required />
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <label class="form-label" for="edit_tanggal">Tanggal</label>
                                        <div class="input-group input-group-merge">
                                            <span class="input-group-text"><i class="ti ti-calendar"></i></span>
                                            <input type="date" class="form-control" id="edit_tanggal"
                                                name="tanggal" required />
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <label class="form-label" for="edit_tempat">Jumlah</label>
                                        <div class="input-group input-group-merge">
                                            <span class="input-group-text"><i class="ti ti-map-pin"></i></span>
                                            <input type="text" id="edit_jumlah" name="jumlah"
                                                class="form-control" required />
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <label class="form-label" for="status">Status</label>
                                        <div class="input-group input-group-merge">
                                            <span class="input-group-text"><i class="ti ti-info-circle"></i></span>
                                            <select id="edit_status" name="edit_status" class="form-select" required>
                                                <option value="pending" selected>Pending</option>
                                                <option value="paid">Paid</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <label class="form-label" for="edit_file">Bukti</label>
                                        <div class="input-group input-group-merge">
                                            <span class="input-group-text"><i class="ti ti-photo"></i></span>
                                            <input type="file" id="edit_file" name="file" class="form-control"
                                                accept="image/*" />
                                        </div>
                                        <div class="form-text">Upload foto Bukti</div>
                                        <div id="current-file" class="mt-2"></div>
                                    </div>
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
                ajax: "{{ route('monitoring.index') }}",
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
                        data: 'anggaran',
                        name: 'anggaran'
                    },
                    {
                        data: 'anggaran',
                        name: 'anggaran'
                    },
                    {
                        data: 'keterangan',
                        name: 'keterangan'
                    },
                ],
                // dom: '<"card-header flex-column flex-md-row"<"head-label text-center"><"dt-action-buttons text-end pt-3 pt-md-0"B>><"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
                // buttons: [{
                //     text: '<i class="ti ti-plus me-sm-1"></i> <span class="d-none d-sm-inline-block">Tambah Penganggaran</span>',
                //     className: 'create-new btn btn-primary',
                //     action: function() {
                //         $('#form-add-new-record')[0].reset();
                //         $('#add-new-record').offcanvas('show');
                //     }
                // }],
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

            $('div.head-label').html('<h5 class="card-title mb-0">Penganggaran dan Realisasi</h5>');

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


        // Edit record handler - tanpa alert loading dan error
        $(document).on('click', '.edit-record', function() {
            var id = $(this).data('id');
            var url = "{{ route('penganggaran-realisasi.edit', ':id') }}".replace(':id', id);

            $.ajax({
                url: url,
                type: 'GET',
                success: function(response) {
                    // Populate form dengan data response
                    $('#edit_id').val(response.id);
                    $('#edit_nama').val(response.nama);
                    $('#edit_keterangan').val(response.keterangan);
                    $('#edit_tanggal').val(response.tanggal.split(' ')[0]);
                    $('#edit_jumlah').val(response.jumlah);
                    $('#edit_status').val(response.status);

                    // Tampilkan file saat ini jika ada
                    if (response.file) {
                        $('#current-file').html(`
                    <small>File saat ini:</small><br>
                    <a href="/storage/file/${response.file}" target="_blank">
                        <img src="/storage/file/${response.file}" width="100" class="img-thumbnail">
                    </a>
                    <div class="form-check mt-2">
                        <input class="form-check-input" type="checkbox" id="remove_file" name="remove_file">
                        <label class="form-check-label" for="remove_file">
                            Hapus file saat ini
                        </label>
                    </div>
                `);
                    } else {
                        $('#current-file').html('<small>Tidak ada file</small>');
                    }

                    $('#edit-record').offcanvas('show');
                },
                error: function() {
                    // Tidak menampilkan alert error
                    console.error('Gagal memuat data kegiatan');
                }
            });
        });

        // Update record handler - hanya tampilkan alert sukses
        $('#form-edit-record').submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            var id = $('#edit_id').val();
            var url = "{{ route('penganggaran-realisasi.update', ':id') }}".replace(':id', id);

            // Tambahkan remove_file ke formData jika dicentang
            if ($('#remove_file').is(':checked')) {
                formData.append('remove_file', true);
            }

            // Nonaktifkan tombol submit
            $('.data-submit').prop('disabled', true)
                .html(
                    '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Menyimpan...'
                );

            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        // Hanya tampilkan alert sukses
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: 'Data berhasil diperbarui',
                            timer: 1500,
                            showConfirmButton: false,
                            timerProgressBar: true
                        }).then(() => {
                            $('#edit-record').offcanvas('hide');
                            $('#kaskeluar-table').DataTable().ajax.reload(null, false);
                        });
                    }
                },
                error: function() {
                    // Tidak menampilkan alert error
                    console.error('Gagal memperbarui data');
                },
                complete: function() {
                    $('.data-submit').prop('disabled', false).html('Update');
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
    </script>

    {{-- @section('js') --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Data grafik Perencanaan
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        const planningData = [12, 19, 15, 8, 10, 12, 18, 14, 16, 11, 9, 13];

        new Chart(document.getElementById('planningChart'), {
            type: 'bar',
            data: {
                labels: months,
                datasets: [{
                    label: 'Perencanaan',
                    data: planningData,
                    backgroundColor: '#7367F0',
                    borderColor: '#7367F0',
                    borderWidth: 0,
                    barThickness: 20,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#666'
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#f0f0f0'
                        },
                        ticks: {
                            color: '#666'
                        }
                    }
                }
            }
        });

        // Data grafik Monitoring
        const completedData = [5, 8, 7, 6, 9, 10, 12, 11, 8, 7, 6, 9];
        const ongoingData = [3, 5, 4, 2, 6, 7, 8, 6, 5, 4, 3, 5];
        const plannedData = [4, 6, 5, 3, 7, 8, 9, 7, 6, 5, 4, 6];

        new Chart(document.getElementById('monitoringChart'), {
            type: 'line',
            data: {
                labels: months,
                datasets: [{
                        label: 'Selesai',
                        data: completedData,
                        borderColor: '#28C76F',
                        backgroundColor: 'rgba(40, 199, 111, 0.1)',
                        borderWidth: 2,
                        tension: 0.3,
                        fill: true
                    },
                    {
                        label: 'Berlangsung',
                        data: ongoingData,
                        borderColor: '#FF9F43',
                        backgroundColor: 'rgba(255, 159, 67, 0.1)',
                        borderWidth: 2,
                        tension: 0.3,
                        fill: true
                    },
                    {
                        label: 'Terencana',
                        data: plannedData,
                        borderColor: '#7367F0',
                        backgroundColor: 'rgba(115, 103, 240, 0.1)',
                        borderWidth: 2,
                        tension: 0.3,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            color: '#666'
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#666'
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#f0f0f0'
                        },
                        ticks: {
                            color: '#666'
                        }
                    }
                }
            }
        });
    </script>
    {{-- @endsection --}}
</body>

</html>
