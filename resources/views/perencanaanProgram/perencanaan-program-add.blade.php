<!-- Modal to add new record -->
                        <div class="offcanvas offcanvas-end" id="add-new-record">
                            <div class="offcanvas-header border-bottom">
                                <h5 class="offcanvas-title" id="exampleModalLabel">Tambah Program Baru</h5>
                                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                                    aria-label="Close"></button>
                            </div>
                            <div class="offcanvas-body flex-grow-1">
                                <form class="add-new-record pt-0 row g-2" id="form-add-new-record"
                                    enctype="multipart/form-data">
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

                                    <!-- Latar Belakang -->
                                    <div class="col-sm-12">
                                        <label class="form-label">Latar Belakang</label>
                                        <textarea name="latar_belakang" class="form-control" rows="2" placeholder="Tuliskan latar belakang" required></textarea>
                                    </div>

                                    <!-- Tujuan -->
                                    <div class="col-sm-12">
                                        <label class="form-label">Tujuan</label>
                                        <textarea name="tujuan" class="form-control" rows="2" placeholder="Tuliskan tujuan program" required></textarea>
                                    </div>

                                    <!-- Kegiatan -->
                                    <div class="col-sm-12">
                                        <label class="form-label">Kegiatan</label>
                                        <textarea name="kegiatan" class="form-control" rows="2" placeholder="Tuliskan kegiatan" required></textarea>
                                    </div>

                                    <!-- Sasaran -->
                                    <div class="col-sm-12">
                                        <label class="form-label">Sasaran</label>
                                        <input type="text" name="sasaran" class="form-control"
                                            placeholder="Masukkan sasaran" required>
                                    </div>

                                    <!-- Waktu -->
                                    <div class="col-sm-12">
                                        <label class="form-label">Waktu</label>
                                        <input type="date" name="waktu" class="form-control"
                                            placeholder="Masukkan waktu pelaksanaan" required>
                                    </div>

                                    <!-- Anggaran -->
                                    <div class="col-sm-12">
                                        <label class="form-label">Anggaran</label>
                                        <input type="number" name="anggaran" class="form-control"
                                            placeholder="Masukkan anggaran" required>
                                    </div>

                                    <!-- Penanggung Jawab -->
                                    <div class="col-sm-12">
                                        <label class="form-label">Penanggung Jawab</label>
                                        <input type="text" name="penanggung_jawab" class="form-control"
                                            placeholder="Masukkan penanggung jawab" required>
                                    </div>

                                    <!-- Keterangan -->
                                    <div class="col-sm-12">
                                        <label class="form-label">Keterangan</label>
                                        <textarea name="keterangan" class="form-control" rows="2" placeholder="Masukkan keterangan tambahan"></textarea>
                                    </div>

                                    <div class="col-sm-12">
                                        <label class="form-label">Status</label>
                                        <select name="status" class="form-select">
                                            <option value="pending" selected>Pending</option>
                                            <option value="approve">Approve</option>
                                            <option value="reject">Reject</option>
                                        </select>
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
