@section('title', 'Berita - Portal Berita')
@section('keywords', 'Portal Berita, Berita Terbaru, Informasi Aktual')
@section('description', 'Portal Berita Online - Dapatkan informasi terbaru dan teraktual')
@section('image', asset('images/logo.png'))

<div class="container mb-5">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <!-- Navbar -->
            <div class="rounded p-3 mb-4">
                <div class="d-flex justify-content-start">
                    <x-utils.nav-bar />
                </div>
            </div>

            <!-- Judul Berita -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="fw-bold text-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                        class="bi bi-newspaper me-2" viewBox="0 0 16 16">
                        <path
                            d="M0 1a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V1zm13 11V2H2v11a1 1 0 0 0 1 1h9a1 1 0 0 0 1-1zM3 3h8v2H3V3zm0 3h8v5H3V6zm9 5h1V6h-1v5z" />
                    </svg>
                    Berita Terkini
                </h4>
            </div>
            <hr />

            <!-- Daftar Berita -->
            <div class="row row-cols-1 row-cols-md-2 g-4 justify-content-center">
                @foreach ($beritas as $berita)
                <div class="col" style="max-width: 500px;">
                    <div class="card border-0 shadow-sm h-100">
                        <img src="{{ asset('storage/' . $berita->image) }}" class="card-img-top rounded-top"
                            alt="{{ $berita->title }}"
                            style="width: 100%; height: 250px; object-fit: cover; margin: 0 auto;">

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">
                                <a href="/berita/{{ $berita->slug }}" class="text-decoration-none text-dark">
                                    {{ $berita->title }}
                                </a>
                            </h5>
                            <p class="text-muted mt-2 flex-grow-1">
                                {{ Str::limit(html_entity_decode(strip_tags($berita->description)), 100, '...') }}
                            </p>
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <span class="text-primary small fw-bold">{{ $berita->category->name }}</span>
                                <span class="text-muted small"> {{
                                    CarbonCarbon::parse($berita->tanggal)->translatedFormat('d F Y') }}
                                </span>
                            </div>

                            <!-- Informasi Penulis dan View Count -->
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <div class="text-muted small">
                                    Penulis: <strong>{{ $berita->user->name }}</strong>
                                </div>
                                <div class="text-muted small">
                                    {{ $berita->view }} Dilihat
                                </div>
                            </div>
                            <a href="{{ route('web.beritas.show', $berita->slug) }}"
                                class="btn btn-outline-primary btn-sm fw-bold px-2 py-1 mt-4 rounded-pill shadow-sm"
                                style="font-size: 0.85rem; transition: all 0.3s ease-in-out;">
                                Baca Selengkapnya →
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $beritas->links() }}
            </div>
        </div>
    </div>
</div>