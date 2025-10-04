<div class="offcanvas offcanvas-end" id="add-new-record">
    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title" id="exampleModalLabel">Tambah Realisasi Baru</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body flex-grow-1">
        <form class="add-new-record pt-0 row g-2" id="form-add-new-record" enctype="multipart/form-data">
            @csrf
            <!-- Nama Program -->
            <div class="col-sm-12">
                <label class="form-label">Nama Program</label>
                <select name="nama_program_id" class="form-select" required>
                    <option value="">Pilih Nama Program</option>
                    @foreach ($namaPrograms as $program)
                        <option value="{{ $program->id }}">{{ $program->nama }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Bidang -->
            <div class="col-sm-12">
                <label class="form-label">Bidang</label>
                <select name="bidang_id" class="form-select" required>
                    <option value="">Pilih Bidang</option>
                    @foreach ($bidangs as $bidang)
                        <option value="{{ $bidang->id }}">{{ $bidang->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-sm-12">
                <label class="form-label" for="nama_program">Nama Kegiatan</label>
                <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="ti ti-calendar-event"></i></span>
                    <input type="text" id="nama_kegiatan" class="form-control" name="nama_kegiatan" placeholder="Nama Kegiatan" required />
                </div>
            </div>

            <div class="col-sm-12">
                <label class="form-label" for="dana_kegiatan">Dana Kegiatan</label>
                <div class="input-group input-group-merge">
                    <span class="input-group-text">Rp</span>
                    <input type="number" class="form-control" id="dana_kegiatan" name="dana_kegiatan" required min="0" step="0.01" />
                </div>
            </div>

            <div class="col-sm-12">
                <label class="form-label" for="dana_realisasi">Dana Realisasi</label>
                <div class="input-group input-group-merge">
                    <span class="input-group-text">Rp</span>
                    <input type="number" class="form-control" id="dana_realisasi" name="dana_realisasi" min="0" step="0.01" />
                </div>
            </div>

            <div class="col-sm-12">
                <label class="form-label" for="tanggal">Tanggal</label>
                <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="ti ti-calendar"></i></span>
                    <input type="date" class="form-control" id="tanggal" name="tanggal" required />
                </div>
            </div>

            <div class="col-sm-12">
                <label class="form-label" for="keterangan">Keterangan</label>
                <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="ti ti-info-circle"></i></span>
                    <input type="text" id="keterangan" name="keterangan" class="form-control" placeholder="Keterangan" />
                </div>
            </div>

            <div class="col-sm-12">
                <label class="form-label" for="deskripsi">Deskripsi</label>
                <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="ti ti-align-left"></i></span>
                    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" placeholder="Deskripsi"></textarea>
                </div>
            </div>

            <!-- Rincian Pengeluaran -->
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6>Rincian Pengeluaran</h6>
                    <button type="button" class="btn btn-sm btn-primary" id="btn-add-rincian">
                        <i class="fas fa-plus me-1"></i>Tambah Rincian
                    </button>
                </div>

                <div id="rincian-container">
                    <!-- Rincian items akan ditambahkan di sini -->
                </div>

                <div class="d-flex justify-content-end mt-3">
                    <div class="me-3">
                        <strong>Total Rincian: <span id="total-rincian">Rp 0</span></strong>
                    </div>
                </div>
            </div>

            <div class="col-sm-12">
                <label class="form-label" for="dana_sisa">Dana Sisa</label>
                <div class="input-group input-group-merge">
                    <span class="input-group-text">Rp</span>
                    <input type="number" class="form-control" id="dana_sisa" name="dana_sisa" min="0" step="0.01" readonly />
                </div>
            </div>

            <div class="col-sm-12">
                <label class="form-label" for="status">Status</label>
                <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="ti ti-info-circle"></i></span>
                    <select class="form-select" id="status" name="status" required>
                        <option value="Pending" selected>Pending</option>
                        <option value="Approve">Approve</option>
                    </select>
                </div>
            </div>

            <div class="col-sm-12">
                <label class="form-label" for="file">File</label>
                <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="ti ti-file"></i></span>
                    <input type="file" id="file" name="file" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx" />
                </div>
                <div class="form-text">Upload dokumen pendukung (PDF, Word, Excel)</div>
            </div>

            <div class="col-sm-12 mt-3">
                <button type="submit" class="btn btn-primary data-submit me-sm-3 me-1">Simpan</button>
                <button type="reset" class="btn btn-outline-secondary" data-bs-dismiss="offcanvas">Batal</button>
            </div>
        </form>
    </div>
</div>
