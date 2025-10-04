<!-- Add Edit Modal -->
<div class="offcanvas offcanvas-end" id="edit-record">
    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title" id="editModalLabel">Edit Galeri</h5>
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
                <label class="form-label" for="edit_judul">Judul</label>
                <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="ti ti-book"></i></span>
                    <input type="text" id="edit_judul" class="form-control" name="judul"
                        required />
                </div>
            </div>
            <div class="col-sm-12">
                <label class="form-label" for="edit_deskripsi">Deskripsi</label>
                <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="ti ti-notes"></i></span>
                    <textarea id="edit_deskripsi" name="deskripsi" class="form-control" rows="3"></textarea>
                </div>
            </div>
            <div class="col-sm-12">
                <label class="form-label" for="edit_file">File</label>
                <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="ti ti-photo"></i></span>
                    <input type="file" id="edit_file" name="file" class="form-control"
                        accept="image/*" />
                </div>
                <div class="form-text">Upload gambar baru untuk mengganti yang lama</div>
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
