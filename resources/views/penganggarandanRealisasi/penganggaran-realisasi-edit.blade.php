<!-- Add Edit Modal -->
<div class="modal fade" id="edit-record" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">Edit Data Realisasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="form-edit-record" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <input type="hidden" id="edit_id" name="id">

                    <div class="p-3" style="max-height: calc(100vh - 150px); overflow-y: auto;">
                        <div class="mb-3">
                            <label class="form-label" for="edit_tanggal">Tanggal</label>
                            <input type="date" id="edit_tanggal" name="tanggal" class="form-control" required />
                        </div>

                        <!-- Nama Program (Dropdown) -->
                        <div class="mb-3">
                            <label for="edit_nama_program_id" class="form-label">Nama Program</label>
                            <select class="form-select" id="edit_nama_program_id" name="nama_program_id" required>
                                <option value="">Pilih Program</option>
                                @foreach ($namaPrograms as $program)
                                    <option value="{{ $program->id }}">{{ $program->nama }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Bidang (Dropdown) -->
                        <div class="col-sm-12 mb-3">
                            <label class="form-label">Bidang</label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="ti ti-category"></i></span>
                                <select id="edit_bidang_id" name="bidang_id" class="form-select" required>
                                    <option value="">Pilih Bidang</option>
                                    @foreach ($bidangs as $bidang)
                                        <option value="{{ $bidang->id }}">{{ $bidang->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="edit_nama_kegiatan">Nama Kegiatan</label>
                            <input type="text" id="edit_nama_kegiatan" name="nama_kegiatan" class="form-control"
                                placeholder="Nama Kegiatan" required />
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="edit_dana_kegiatan">Dana Kegiatan</label>
                            <input type="number" id="edit_dana_kegiatan" name="dana_kegiatan" class="form-control"
                                placeholder="Dana Kegiatan" required min="0" step="0.01" />
                        </div>

                        <!-- Rincian Pengeluaran Section -->
                        <div class="card mb-3">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h6 class="mb-0">Rincian Pengeluaran</h6>
                                <button type="button" class="btn btn-sm btn-primary" id="edit_btn_add_rincian">
                                    <i class="ti ti-plus me-1"></i>Tambah
                                </button>
                            </div>
                            <div class="card-body">
                                <div id="edit_rincian_container">
                                    <!-- Rincian items will be added here dynamically -->
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <span>Total Realisasi:</span>
                                    <strong id="edit_total_rincian">Rp 0</strong>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="edit_dana_realisasi">Dana Realisasi</label>
                            <input type="number" id="edit_dana_realisasi" name="dana_realisasi" class="form-control"
                                placeholder="Dana Realisasi" required min="0" step="0.01" readonly />
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="edit_dana_sisa">Dana Sisa</label>
                            <input type="number" id="edit_dana_sisa" name="dana_sisa" class="form-control"
                                placeholder="Dana Sisa" required min="0" step="0.01" readonly />
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="edit_keterangan">Keterangan</label>
                            <textarea id="edit_keterangan" name="keterangan" class="form-control" placeholder="Keterangan tambahan"
                                rows="2"></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="edit_deskripsi">Deskripsi</label>
                            <textarea id="edit_deskripsi" name="deskripsi" class="form-control" placeholder="Deskripsi kegiatan"
                                rows="2"></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="edit_status">Status</label>
                            <select id="edit_status" name="status" class="form-select" required>
                                {{-- <option value="Menunggu">Menunggu</option> --}}
                                <option value="Pending">Pending</option>
                                <option value="Approved">Approved</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="edit_file">File</label>
                            <input type="file" id="edit_file" name="file" class="form-control"
                                accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png" />
                            <small class="text-muted">Format: pdf, doc, xls, jpg, png (Max: 2MB)</small>
                            <div id="edit_current_file" class="mt-2"></div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary"
                            data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary data-submit">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
