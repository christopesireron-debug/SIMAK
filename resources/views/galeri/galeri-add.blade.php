<!-- Modal to add new record -->
<div class="offcanvas offcanvas-end" id="add-new-record">
    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title" id="exampleModalLabel">Tambah Galeri Baru</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
            aria-label="Close"></button>
    </div>
    <div class="offcanvas-body flex-grow-1">
        <form class="add-new-record pt-0 row g-2" id="form-add-new-record"
            enctype="multipart/form-data">
            @csrf
            <div class="col-sm-12">
                <label class="form-label" for="judul">Judul</label>
                <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="ti ti-book"></i></span>
                    <input type="text" id="judul" class="form-control" name="judul"
                        placeholder="Judul" required />
                </div>
            </div>
            <div class="col-sm-12">
                <label class="form-label" for="deskripsi">Deskripsi</label>
                <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="ti ti-notes"></i></span>
                    <textarea id="deskripsi" name="deskripsi" class="form-control" placeholder="Deskripsi" rows="3"></textarea>
                </div>
            </div>
            <div class="col-sm-12">
                <label class="form-label" for="file">File</label>
                <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="ti ti-photo"></i></span>
                    <input type="file" id="file" name="file" class="form-control"
                        accept="image/*" required />
                </div>
                <div class="form-text">Upload gambar untuk galeri</div>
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
