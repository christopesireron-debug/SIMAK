<!-- Edit Modal -->
<div class="offcanvas offcanvas-end" id="edit-record">
    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title" id="editModalLabel">Edit Program</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body flex-grow-1">
        <form id="form-edit-record" class="pt-0 row g-2" enctype="multipart/form-data">
            @csrf
            <input type="hidden" id="edit_id" name="id">

            <!-- Nama Program -->
            <div class="col-sm-12">
                <label for="edit_nama_program_id" class="form-label">Nama Program</label>
                <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="ti ti-list"></i></span>
                    <select class="form-select" id="edit_nama_program_id" name="nama_program_id" required>
                        <option value="">Pilih Program</option>
                        @foreach ($namaPrograms as $program)
                            <option value="{{ $program->id }}">{{ $program->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="invalid-feedback" id="edit_nama_program_id_error"></div>
            </div>

            <!-- Bidang -->
            <div class="col-sm-12">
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
                <div class="invalid-feedback" id="edit_bidang_id_error"></div>
            </div>

            <!-- Latar Belakang -->
            <div class="col-sm-12">
                <label class="form-label">Latar Belakang</label>
                <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="ti ti-notes"></i></span>
                    <textarea id="edit_latar_belakang" name="latar_belakang" class="form-control" rows="3" required></textarea>
                </div>
                <div class="invalid-feedback" id="edit_latar_belakang_error"></div>
            </div>

            <!-- Tujuan -->
            <div class="col-sm-12">
                <label class="form-label">Tujuan</label>
                <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="ti ti-target"></i></span>
                    <textarea id="edit_tujuan" name="tujuan" class="form-control" rows="3" required></textarea>
                </div>
                <div class="invalid-feedback" id="edit_tujuan_error"></div>
            </div>

            <!-- Kegiatan -->
            <div class="col-sm-12">
                <label class="form-label">Kegiatan</label>
                <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="ti ti-checklist"></i></span>
                    <textarea id="edit_kegiatan" name="kegiatan" class="form-control" rows="3" required></textarea>
                </div>
                <div class="invalid-feedback" id="edit_kegiatan_error"></div>
            </div>

            <!-- Sasaran -->
            <div class="col-sm-12">
                <label class="form-label">Sasaran</label>
                <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="ti ti-users"></i></span>
                    <input type="text" id="edit_sasaran" name="sasaran" class="form-control" required>
                </div>
                <div class="invalid-feedback" id="edit_sasaran_error"></div>
            </div>

            <!-- Waktu -->
            <div class="col-sm-12">
                <label class="form-label">Waktu</label>
                <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="ti ti-calendar"></i></span>
                    <input type="date" id="edit_waktu" name="waktu" class="form-control" required>
                </div>
                <div class="invalid-feedback" id="edit_waktu_error"></div>
            </div>

            <!-- Anggaran -->
            <div class="col-sm-12">
                <label class="form-label">Anggaran</label>
                <div class="input-group input-group-merge">
                    <span class="input-group-text">Rp</span>
                    <input type="text" id="edit_anggaran" name="anggaran" class="form-control currency-input" required>
                </div>
                <div class="invalid-feedback" id="edit_anggaran_error"></div>
            </div>

            <!-- Penanggung Jawab -->
            <div class="col-sm-12">
                <label class="form-label">Penanggung Jawab</label>
                <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="ti ti-user"></i></span>
                    <input type="text" id="edit_penanggung_jawab" name="penanggung_jawab" class="form-control" required>
                </div>
                <div class="invalid-feedback" id="edit_penanggung_jawab_error"></div>
            </div>

            <!-- Keterangan -->
            <div class="col-sm-12">
                <label class="form-label">Keterangan</label>
                <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="ti ti-info-circle"></i></span>
                    <textarea id="edit_keterangan" name="keterangan" class="form-control" rows="2"></textarea>
                </div>
            </div>

            <!-- Status -->
            <div class="col-sm-12">
                <label class="form-label">Status</label>
                <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="ti ti-status-change"></i></span>
                    <select id="edit_status" name="status" class="form-select">
                        <option value="pending">Pending</option>
                        <option value="approve">Approve</option>
                        <option value="reject">Reject</option>
                    </select>
                </div>
            </div>

            <!-- Tombol -->
            <div class="col-sm-12 mt-3">
                <button type="submit" id="edit-submit-btn" class="btn btn-primary data-submit me-sm-3 me-1">Update</button>
                <button type="reset" class="btn btn-outline-secondary" data-bs-dismiss="offcanvas">Batal</button>
            </div>
        </form>
    </div>
</div>
