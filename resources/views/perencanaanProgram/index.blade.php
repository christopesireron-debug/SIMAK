<!doctype html>
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact" dir="ltr"
    data-theme="theme-default" data-assets-path="../../assets/" data-template="vertical-menu-template">
<meta name="csrf-token" content="{{ csrf_token() }}">

<head>
    <style>
        /* CSS yang sudah ada (tetap sama) */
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
                        <h4 class="py-3 mb-4"><span class="text-muted fw-light">Dashboard/</span> Perencanaan</h4>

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
                                            <th>Kegiatan</th>
                                            {{-- <th>Sasaran</th> --}}
                                            <th>Waktu</th>
                                            <th>Anggaran</th>
                                            <th>Penanggung Jawab</th>
                                            <th>Status</th>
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

                        @include('perencanaanProgram.perencanaan-program-add')
                        @include('perencanaanProgram.perencanaan-program-edit')
                        <!-- Detail Modal -->
                        <div class="offcanvas offcanvas-end" id="detail-record" tabindex="-1"
                            aria-labelledby="detailModalLabel">
                            <div class="offcanvas-header bg-primary text-white">
                                <div class="w-100">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h4 class="offcanvas-title mb-0">
                                            <i class="bi bi-info-circle-fill me-2"></i>Detail Program
                                        </h4>
                                        <button type="button" class="btn-close btn-close-white"
                                            data-bs-dismiss="offcanvas" aria-label="Close"></button>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <span class="badge me-2" id="detail_status_badge">Pending</span>
                                        <small class="text-white-50">ID: <span id="detail_id">-</span></small>
                                    </div>
                                </div>
                            </div>

                            <div class="offcanvas-body p-0">
                                <!-- Header Info -->
                                <div class="bg-light p-4 border-bottom">
                                    <div class="program-info">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="bi bi-calendar-event text-primary me-2"></i>
                                            <h6 class="mb-0 text-dark">Informasi Program</h6>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 mb-2">
                                                <label class="text-muted small mb-1">Nama Program</label>
                                                <p class="mb-0 fw-semibold text-dark" id="detail_nama_program">-</p>
                                            </div>
                                            <div class="col-12 mb-2">
                                                <label class="text-muted small mb-1">Bidang</label>
                                                <p class="mb-0 fw-semibold text-dark" id="detail_nama_bidang">-</p>
                                            </div>
                                            <div class="col-12">
                                                <label class="text-muted small mb-1">Waktu Pelaksanaan</label>
                                                <p class="mb-0 fw-semibold text-dark" id="detail_waktu">-</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Content -->
                                <div class="p-4">
                                    <!-- Deskripsi Program -->
                                    <div class="card mb-4">
                                        <div class="card-header bg-transparent">
                                            <h6 class="mb-0">
                                                <i class="bi bi-file-text text-primary me-2"></i>
                                                Deskripsi Program
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="mb-3">
                                                <label class="form-label text-muted small mb-1">Latar Belakang</label>
                                                <div class="bg-light p-3 rounded" id="detail_latar_belakang">
                                                    <p class="mb-0 text-dark">-</p>
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label text-muted small mb-1">Tujuan</label>
                                                <div class="bg-light p-3 rounded" id="detail_tujuan">
                                                    <p class="mb-0 text-dark">-</p>
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label text-muted small mb-1">Kegiatan</label>
                                                <div class="bg-light p-3 rounded" id="detail_kegiatan">
                                                    <p class="mb-0 text-dark">-</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Informasi Detail -->
                                    <div class="card mb-4">
                                        <div class="card-header bg-transparent">
                                            <h6 class="mb-0">
                                                <i class="bi bi-clipboard-data text-primary me-2"></i>
                                                Informasi Detail
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label text-muted small mb-1">Sasaran</label>
                                                    <div class="p-2">
                                                        <span class="fw-semibold text-dark"
                                                            id="detail_sasaran">-</span>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label text-muted small mb-1">Penanggung
                                                        Jawab</label>
                                                    <div class="p-2">
                                                        <span class="fw-semibold text-dark"
                                                            id="detail_penanggung_jawab">-</span>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label text-muted small mb-1">Anggaran</label>
                                                    <div class="p-2">
                                                        <span class="fw-semibold text-success fs-5"
                                                            id="detail_anggaran">-</span>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label text-muted small mb-1">Status</label>
                                                    <div class="p-2">
                                                        <span class="badge" id="detail_status_display">-</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Keterangan Tambahan -->
                                    <div class="card">
                                        <div class="card-header bg-transparent">
                                            <h6 class="mb-0">
                                                <i class="bi bi-chat-text text-primary me-2"></i>
                                                Keterangan Tambahan
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="bg-light p-3 rounded">
                                                <p class="mb-0 text-dark" id="detail_keterangan">Tidak ada keterangan
                                                    tambahan</p>
                                            </div>
                                        </div>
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
        $(document).ready(function() {
            var table = $('#kaskeluar-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('perencanaan-program.index') }}",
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
                    {
                        data: 'kegiatan',
                        name: 'kegiatan'
                    },
                    // {
                    //     data: 'sasaran',
                    //     name: 'sasaran'
                    // },
                    {
                        data: 'waktu',
                        name: 'waktu'
                    },
                    {
                        data: 'anggaran',
                        name: 'anggaran',
                        render: function(data) {
                            return formatRupiah(data);
                        }
                    },
                    {
                        data: 'penanggung_jawab',
                        name: 'penanggung_jawab'
                    },
                    {
                        data: 'status',
                        name: 'status',
                        render: function(data) {
                            let badgeClass = 'bg-secondary';
                            if (data === 'approve') badgeClass = 'bg-success';
                            if (data === 'pending') badgeClass = 'bg-warning';
                            if (data === 'reject') badgeClass = 'bg-danger';

                            return `<span class="badge ${badgeClass}">${data}</span>`;
                        }
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ],
                dom: '<"card-header flex-column flex-md-row"<"head-label text-center"><"dt-action-buttons text-end pt-3 pt-md-0"B>><"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
                buttons: [{
                    text: '<i class="ti ti-plus me-sm-1"></i> <span class="d-none d-sm-inline-block">Tambah Perencanaan</span>',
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

            $('div.head-label').html('<h5 class="card-title mb-0">Perencanaan Program</h5>');

            // store
            $('#form-add-new-record').submit(function(e) {
                e.preventDefault();
                var formData = new FormData(this);

                // Show loading SweetAlert
                let swalInstance = Swal.fire({
                    title: 'Menyimpan Data',
                    html: 'Sedang memproses Perencanaan Program...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: "{{ route('perencanaan-program.store') }}",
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
                            text: response.message || 'Program berhasil ditambahkan',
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
                var url = "{{ route('perencanaan-program.destroy', ':id') }}".replace(':id', id);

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

            // Edit record handler
            $(document).on('click', '.edit-record', function(e) {
                e.preventDefault();

                let id = $(this).data('id');

                // Cek ID sebelum request
                if (!id || isNaN(id) || id <= 0) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'ID tidak valid'
                    });
                    return;
                }

                // Tampilkan loading
                Swal.fire({
                    title: 'Memuat Data',
                    text: 'Sedang mengambil data program...',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });

                $.ajax({
                    url: `/perencanaan-program/${id}/edit`,
                    type: 'GET',
                    success: function(response) {
                        Swal.close();
                        if (response.success) {
                            // Isi form edit
                            $('#edit_id').val(response.data.id);
                            $('#edit_nama_program_id').val(response.data.nama_program_id);
                            $('#edit_bidang_id').val(response.data.bidang_id);
                            $('#edit_latar_belakang').val(response.data.latar_belakang);
                            $('#edit_tujuan').val(response.data.tujuan);
                            $('#edit_kegiatan').val(response.data.kegiatan);
                            $('#edit_sasaran').val(response.data.sasaran);

                            if (response.data.waktu) {
                                let date = new Date(response.data.waktu);
                                $('#edit_waktu').val(date.toISOString().split('T')[0]);
                            }

                            $('#edit_anggaran').val(response.data.anggaran);
                            $('#edit_penanggung_jawab').val(response.data.penanggung_jawab);
                            $('#edit_keterangan').val(response.data.keterangan || '');
                            $('#edit_status').val(response.data.status || 'pending');

                            // Tampilkan offcanvas
                            let editOffcanvas = new bootstrap.Offcanvas(document.getElementById(
                                'edit-record'));
                            editOffcanvas.show();
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: response.message || 'Gagal memuat data program'
                            });
                        }
                    },
                    error: function(xhr) {
                        Swal.close();
                        let msg = 'Gagal memuat data program';
                        if (xhr.status === 404) msg = 'Program tidak ditemukan';
                        else if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr
                            .responseJSON.message;

                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: msg
                        });
                    }
                });
            });


            // Update record handler
            $('#form-edit-record').submit(function(e) {
                e.preventDefault();

                const id = $('#edit_id').val();
                const formData = new FormData(this);

                // Tampilkan loading
                $('#edit-submit-btn').prop('disabled', true).html(`
        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
        Menyimpan...
    `);

                $.ajax({
                    url: `/perencanaan-program/${id}`,
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-HTTP-Method-Override': 'PUT'
                    },
                    success: function(response) {
                        // Tutup offcanvas
                        const editOffcanvas = bootstrap.Offcanvas.getInstance(document
                            .getElementById('edit-record'));
                        editOffcanvas.hide();

                        // Refresh DataTables
                        table.ajax.reload(null, false);

                        // Tampilkan pesan sukses
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: response.message || 'Program berhasil diperbarui',
                            timer: 1500,
                            showConfirmButton: false
                        });
                    },
                    error: function(xhr) {
                        let errorMessage = 'Gagal memperbarui program';

                        if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                            const errors = xhr.responseJSON.errors;
                            errorMessage = 'Validasi gagal:\n';

                            $.each(errors, function(field, messages) {
                                errorMessage += '- ' + messages.join(', ') + '\n';
                            });
                        } else if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }

                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: errorMessage
                        });
                    },
                    complete: function() {
                        // Reset loading state
                        $('#edit-submit-btn').prop('disabled', false).html('Update');
                    }
                });
            });

            // Handler for status change button click
            $(document).on('click', '.btn-status', function() {
                const id = $(this).data('id');
                const currentStatus = $(this).data('status');

                // Set form values
                $('#status_id').val(id);
                $('#current_status').val(currentStatus);
                $('#status_catatan').val('');

                // Show modal
                $('#changeStatusModal').modal('show');
            });

            $('#form-change-status').submit(function(e) {
                e.preventDefault();

                const id = $('#status_id').val();
                const url = "{{ route('perencanaan-program.update-status', ':id') }}".replace(':id', id);
                const formData = $(this).serialize();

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
                        table.ajax.reload(null, false);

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

            // details
            $(document).on('click', '.show-record', function() {
                const id = $(this).data('id');

                // Panggil API untuk ambil data program berdasarkan ID
                $.ajax({
                    url: `/perencanaan-program/${id}`,
                    type: 'GET',
                    success: function(res) {
                        if (res.success) {
                            const data = res.data;

                            $('#detail_nama_program').text(data.nama_program);
                            $('#detail_nama_bidang').text(data.nama_bidang);
                            $('#detail_latar_belakang').html(data.latar_belakang);
                            $('#detail_tujuan').html(data.tujuan);
                            $('#detail_kegiatan').html(data.kegiatan);
                            $('#detail_sasaran').text(data.sasaran);
                            $('#detail_waktu').text(data.waktu);
                            $('#detail_anggaran').text(formatRupiah(data.anggaran));
                            $('#detail_penanggung_jawab').text(data.penanggung_jawab);
                            $('#detail_keterangan').html(data.keterangan || '-');

                            // Ubah status badge
                            $('#detail_status_badge')
                                .removeClass('badge-success badge-warning badge-danger')
                                .addClass(getStatusBadgeClass(data.status))
                                .text(data.status.charAt(0).toUpperCase() + data.status.slice(
                                    1));

                            // Tampilkan offcanvas
                            const offcanvas = new bootstrap.Offcanvas(document.getElementById(
                                'detail-record'));
                            offcanvas.show();
                        } else {
                            alert('Data tidak ditemukan');
                        }
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                        alert('Gagal mengambil data program.');
                    }
                });
            });

            // Format angka ke format rupiah
            function formatRupiah(angka) {
                return 'Rp ' + parseInt(angka).toLocaleString('id-ID');
            }

            // Ubah warna badge sesuai status
            function getStatusBadgeClass(status) {
                switch (status) {
                    case 'approve':
                        return 'badge bg-success';
                    case 'pending':
                        return 'badge bg-warning';
                    case 'reject':
                        return 'badge bg-danger';
                    default:
                        return 'badge bg-secondary';
                }
            }
        });
    </script>
</body>

</html>
