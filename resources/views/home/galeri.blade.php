<section id="landingTeam" class="section-py landing-team">
    <div class="container">
        <div class="text-center mb-3 pb-1">
            <span class="badge bg-label-primary">Our Great Team</span>
        </div>
        <h3 class="text-center mb-1">
            <span class="position-relative fw-bold z-1">Galeri
                <img src="../../assets/img/front-pages/icons/section-title-icon.png" alt="laptop charging"
                    class="section-title-img position-absolute object-fit-contain bottom-0 z-n1" />
            </span>
        </h3>

        <div class="row gy-5 mt-2">
            @foreach ($galeri as $item)
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="card shadow-none h-100">
                        <div class="bg-label-primary position-relative team-image-box">
                            <img src="{{ asset('storage/galeri/' . $item->file) }}"
                                 class="gallery-img w-100"
                                 alt="{{ $item->judul }}" />
                        </div>
                        <div class="card-body border border-top-0 border-label-primary text-center">
                            <h5 class="card-title mb-0">{{ $item->judul }}</h5>
                            <p class="text-muted mb-0">{{ Str::limit($item->deskripsi, 50) }}</p>
                        </div>
                    </div>
                </div>
            @endforeach

            @if ($galeri->count() == 0)
                <div class="col-12 text-center mt-5">
                    <p class="text-muted">Tidak ada galeri yang ditampilkan.</p>
                </div>
            @endif
        </div>
    </div>
</section>
