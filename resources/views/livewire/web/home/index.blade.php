@section('title')
Kejari Muara Enim 
@stop
@section('image')
{{ asset('images/logo.png') }}
@stop

<div>
    <div class="container" style="margin-bottom: 120px">

        <!-- Search Bar -->
        <x-utils.nav-bar />

        <!-- Sliders -->
        <div class="container-fluid mt-4">
            <div class="row justify-content-center">
                <div class="col-12">
                    <div id="carouselExample" class="carousel slide carousel-fade shadow-lg rounded overflow-hidden"
                        data-bs-ride="carousel" data-bs-interval="4000">

                        <!-- Indicators -->
                        <div class="carousel-indicators">
                            @foreach ($sliders as $key => $slider)
                            <button type="button" data-bs-target="#carouselExample" data-bs-slide-to="{{ $key }}"
                                class="@if($key == 0) active @endif" aria-current="true"
                                aria-label="Slide {{ $key + 1 }}"></button>
                            @endforeach
                        </div>

                        <!-- Carousel Items -->
                        <div class="carousel-inner">
                            @foreach ($sliders as $key => $slider)
                            <div class="carousel-item @if($key == 0) active @endif">
                                {{-- <a href="{{ $slider->link ?? '#' }}" target="_blank"> --}}
                                <img src="{{ asset('/storage/' . $slider->image) }}" class="d-block w-100 slider-img"
                                    alt="Slide Image">
                                <!-- Original captions for md screens and up -->
                                <div class="carousel-caption slider-caption">
                                    <div class="caption-overlay"></div>
                                    <h3 class="h5 d-none d-md-block">{{ $slider->title ?? 'Selamat Datang di Website
                                            Kami' }}</h3>
                                    <p class="d-none d-md-block">{{ $slider->description ?? 'Temukan pengalaman
                                            terbaik dengan layanan unggulan kami.' }}</p>

                                    <!-- New mobile-only captions -->
                                    <h3 class="h5 d-md-none" style="font-size: 14px;">{{ $slider->title ?? 'Selamat
                                            Datang di Website Kami' }}</h3>
                                    <p class="d-md-none" style="font-size: 12px;">{{ $slider->description ??
                                            'Temukan pengalaman terbaik dengan layanan unggulan kami.' }}</p>
                                </div>
                                </a>
                            </div>
                            @endforeach
                        </div>

                        <!-- Controls -->
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample"
                            data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselExample"
                            data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>


        <!-- Categories -->
        <div class="row justify-content-center mt-4 mb-5">
            <div class="col-md-8 text-center">
                <div class="d-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-newspaper text-primary fs-3"></i>
                    <h3 class="fw-bold text-dark m-0">BLOG</h3>
                </div>
                <div class="blog-underline mx-auto"></div>

                <div class="row mt-4 g-3 justify-content-center">
                    @foreach ($categories as $category)
                    <div class="col-6 col-md-4">
                        <a href="/category/{{ $category->slug }}" wire:navigate class="text-decoration-none">
                            <div class="card border-0 rounded-4 shadow-sm text-center p-3 hover-shadow transition">
                                <div class="d-flex flex-column align-items-center">
                                    <img src="{{ asset('/storage/' . $category->image) }}"
                                        class="img-fluid rounded-circle border border-2 border-light shadow-sm"
                                        width="80" height="80">
                                    <h6 class="mt-3 fw-semibold text-dark">{{ $category->name }}</h6>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Berita Popular -->
        <div class="row justify-content-center mt-5">
            <div class="col-12 col-lg-8 ">
                <div class="d-flex justify-content-between">
                    <div>
                        <span class="fs-5 fw-bold">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                                class="bi bi-newspaper mb-1" viewBox="0 0 16 16">
                                <path d="M0 0h4v12H0zM5 0h10v2H5zm0 3h10v2H5zm0 3h10v2H5zm0 3h6v2H5zm0 3h3v2H5z" />
                            </svg>
                            BERITA <span class="text-orange">TERKINI</span>
                        </span>
                    </div>
                    <div>
                        <a href="/beritas" wire:navigate class="text-decoration-none text-orange fw-bold">
                            Lihat Lainnya
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-arrow-right" viewBox="0 0 16 16">
                                <path fill-rule="evenodd"
                                    d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8" />
                            </svg>
                        </a>
                    </div>
                </div>

                <hr />

                <div class="row g-4 d-flex justify-content-center">
                    @foreach ($getBeritas as $berita)
                    <x-cards.berita :berita="$berita" />
                    @endforeach
                </div>
            </div>
            <div class="col-12 col-lg-4"></div>
        </div>

        <!-- Tentang Kami -->
        {{-- <div class="container my-5">
            <div class="row justify-content-center">
                <div class="col-md-10">
                    <div id="profil" class="card shadow-lg rounded-lg overflow-hidden">
                        <div class="card-header bg-white text-center py-4 border-0">
                            <img src="{{ asset('images/logo1.png') }}" class="img-fluid" style="max-width: 120px;">
    </div>
    <div class="card-body p-4 text-center">
        <h3 class="text-success fw-bold">Apa Itu Kejari?</h3>
        <p class="text-muted">
            Kejaksaan Negeri Muara Enim adalah lembaga yang berperan dalam bidang penegakan hukum,
            intelijen, perdata, dan pengawasan di wilayah Muara Enim. Kami berkomitmen memberikan
            keadilan
            yang transparan dan profesional.
        </p>
    </div>
</div>

<!-- Visi & Misi -->
<div id="visi-misi" class="card shadow-lg rounded-lg overflow-hidden mt-4">
    <div class="card-body p-4 text-center">
        <h3 class="text-success fw-bold">Visi</h3>
        <p class="text-muted fst-italic">
            "Mewujudkan Kejaksaan Negeri yang profesional, transparan, dan akuntabel dalam
            menegakkan hukum
            serta memberikan pelayanan prima kepada masyarakat."
        </p>
        <h3 class="text-success fw-bold mt-4">Misi</h3>
        <ul class="list-group list-group-flush text-start text-center">
            <li class="list-group-item border-0 py-2">
                <i class="bi bi-check-circle-fill text-success me-2"></i> Menegakkan hukum secara
                adil dan profesional.
            </li>
            <li class="list-group-item border-0 py-2">
                <i class="bi bi-check-circle-fill text-success me-2"></i> Meningkatkan integritas
                dan transparansi dalam pelayanan.
            </li>
            <li class="list-group-item border-0 py-2">
                <i class="bi bi-check-circle-fill text-success me-2"></i> Mengoptimalkan peran
                intelijen hukum.
            </li>
            <li class="list-group-item border-0 py-2">
                <i class="bi bi-check-circle-fill text-success me-2"></i> Mengedukasi masyarakat
                tentang hukum.
            </li>
        </ul>
    </div>
</div>

<!-- Sejarah Kejari -->
<div id="sejarah" class="card shadow-lg rounded-lg overflow-hidden mt-4">
    <div class="card-body p-4 text-center">
        <h3 class="text-success fw-bold">Sejarah Kejari Muara Enim</h3>
        <p class="text-muted">Menelusuri perjalanan panjang Kejaksaan Negeri Muara Enim</p>
        <div class="timeline mt-4">
            <div class="timeline-item mb-3">
                <div class="timeline-content p-3 shadow-sm rounded bg-light">
                    <h5 class="fw-bold text-success">Tahun 1965</h5>
                    <p class="text-muted mb-0">Didirikan sebagai bagian dari sistem peradilan di
                        Indonesia.</p>
                </div>
            </div>
            <div class="timeline-item mb-3">
                <div class="timeline-content p-3 shadow-sm rounded bg-light">
                    <h5 class="fw-bold text-success">Tahun 1980</h5>
                    <p class="text-muted mb-0">Memperluas bidang hukum dan pelayanan kepada
                        masyarakat.</p>
                </div>
            </div>
            <div class="timeline-item mb-3">
                <div class="timeline-content p-3 shadow-sm rounded bg-light">
                    <h5 class="fw-bold text-success">Tahun 2000</h5>
                    <p class="text-muted mb-0">Meningkatkan sistem transparansi dan akuntabilitas.
                    </p>
                </div>
            </div>
            <div class="timeline-item">
                <div class="timeline-content p-3 shadow-sm rounded bg-light">
                    <h5 class="fw-bold text-success">Saat Ini</h5>
                    <p class="text-muted mb-0">Menjadi institusi hukum yang lebih modern dan
                        profesional.</p>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
</div>
</div> --}}

{{--
        <!-- Tim Kami -->
        <div id="tim-kami" class="card shadow-lg rounded-lg overflow-hidden mt-4">
            <div class="card-body p-5">
                <h3 class="text-success fw-bold text-center">Tim Kami</h3>
                <p class="text-muted text-center">Mengenal lebih dekat tim Kejari Muara Enim</p>

                <div class="row text-center mt-4">
                    <!-- Anggota Tim 1 -->
                    <div class="col-md-4 mb-4">
                        <div class="card border-0 shadow-sm">
                            <img src="{{ asset('images/tim1.jpg') }}" class="card-img-top rounded-circle mx-auto mt-3"
style="width: 120px; height: 120px; object-fit: cover;">
<div class="card-body">
    <h5 class="fw-bold text-success">Nama Anggota 1</h5>
    <p class="text-muted mb-1">Jabatan</p>
    <small class="text-muted">Deskripsi singkat tentang anggota tim ini.</small>
</div>
</div>
</div>

<!-- Anggota Tim 2 -->
<div class="col-md-4 mb-4">
    <div class="card border-0 shadow-sm">
        <img src="{{ asset('images/tim2.jpg') }}" class="card-img-top rounded-circle mx-auto mt-3"
            style="width: 120px; height: 120px; object-fit: cover;">
        <div class="card-body">
            <h5 class="fw-bold text-success">Nama Anggota 2</h5>
            <p class="text-muted mb-1">Jabatan</p>
            <small class="text-muted">Deskripsi singkat tentang anggota tim ini.</small>
        </div>
    </div>
</div>

<!-- Anggota Tim 3 -->
<div class="col-md-4 mb-4">
    <div class="card border-0 shadow-sm">
        <img src="{{ asset('images/tim3.jpg') }}" class="card-img-top rounded-circle mx-auto mt-3"
            style="width: 120px; height: 120px; object-fit: cover;">
        <div class="card-body">
            <h5 class="fw-bold text-success">Nama Anggota 3</h5>
            <p class="text-muted mb-1">Jabatan</p>
            <small class="text-muted">Deskripsi singkat tentang anggota tim ini.</small>
        </div>
    </div>
</div>
</div>
</div>
</div> --}}

</div>
</div>
