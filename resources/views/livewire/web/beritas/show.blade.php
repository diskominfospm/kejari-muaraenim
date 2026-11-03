<div>
    <!-- Elemen root wajib -->
    @section('title')
    {{ $berita->title }} - Berita Terkini
    @stop

    @section('keywords')
    Berita, Update Berita, Info Terkini
    @stop

    @section('description')
    {{ Str::limit(strip_tags($berita->description), 150, '...') }}
    @stop

    @section('image')
    {{ asset('/storage/' . $berita->image) }}
    @stop

    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <!-- Navbar -->
                <div class="rounded-bottom  p-3 mb-4">
                    <x-utils.nav-bar />
                </div>

                <div class="row">
                    <!-- Kolom utama (Berita) -->
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-sm rounded-lg p-4">
                            <h2 class="fw-bold text-dark">{{ $berita->title }}</h2>

                            <div class="d-flex justify-content-between text-muted mt-2">
                                <span class="d-flex align-items-center">
                                    <i class="bi bi-calendar me-2 text-primary"></i>
                                    {{ \Carbon\Carbon::parse($berita->tanggal)->translatedFormat('d F Y') }}
                                </span>
                                <span class="text-white px-3 py-1 rounded-3 bg-gradient bg-primary">
                                    <i class="bi bi-folder-fill me-1"></i>
                                    {{ $berita->category->name }}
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

                            <!-- Gambar utama lebih besar & stylish -->
                            <div class="text-center mt-4">
                                <img src="{{ asset('/storage/' . $berita->image) }}" alt="{{ $berita->title }}"
                                    class="img-fluid rounded-4 shadow-sm"
                                    style="width: 100%; height: auto; object-fit: cover; transition: 0.3s ease-in-out;"
                                    onmouseover="this.style.transform='scale(1.02)';"
                                    onmouseout="this.style.transform='scale(1)';">
                            </div>

                            <p class="mt-4 fs-5 lh-lg text-wrap text-dark">
                                {!! $berita->description !!}
                            </p>
                        </div>
                    </div>

                    <!-- Sidebar (Kategori Lainnya) -->
                    <div class="col-lg-4">
                        <div class="card border-0 shadow-sm rounded-lg">
                            <div class="card-body p-4">
                                <h5 class="fw-bold mb-3 text-primary">Kategori Lain</h5>
                                <ul class="list-group">
                                    @if(!empty($categories) && $categories->count() > 0)
                                    @foreach($categories as $category)
                                    <li class="list-group-item border-0">
                                        <strong class="text-primary">{{ $category->name }}</strong>
                                        @if($category->beritas->where('tanggal', '<=', now())->count() > 0)
                                            <ul class="list-unstyled ms-3 mt-2">
                                                @foreach($category->beritas as $berita)
                                                @if($berita->tanggal <= now()) <li
                                                    class="mb-3 p-2 rounded shadow-sm bg-light d-flex align-items-center"
                                                    style="transition: 0.3s ease-in-out;"
                                                    onmouseover="this.style.background='#eef';"
                                                    onmouseout="this.style.background='#f9f9f9';">
                                                    <a href="{{ route('web.beritas.show', $berita->slug) }}"
                                                        class="text-decoration-none text-secondary d-flex align-items-center w-100">
                                                        <img src="{{ asset('/storage/' . $berita->image) }}"
                                                            class="rounded me-3 shadow-sm"
                                                            style="width: 80px; height: 80px; object-fit: cover; border-radius: 10px;">
                                                        <span class="fw-semibold text-dark">
                                                            {{ Str::limit($berita->title, 50) }}
                                                        </span>
                                                    </a>
                                    </li>
                                    @endif
                                    @endforeach
                                </ul>
                                @endif
                                </li>
                                @endforeach
                                @else
                                <li class="list-group-item text-muted text-center">Tidak ada kategori lain</li>
                                @endif
                                </ul>
                            </div>
                        </div>
                    </div>


                </div> <!-- Penutup row -->
            </div>
        </div>
    </div>
</div> <!-- Tutup elemen root -->