<div>
    <!-- Tambahkan elemen root di sini -->
    <!-- Navbar tetap full width -->
    <div iv class="container-fluid">
        <div class="rounded-bottom-custom  p-3 mb-4 w-100">
            <div class="d-flex justify-content-start">
                <x-utils.nav-bar />
            </div>
        </div>
    </div>

    <!-- Konten dengan batas lebar -->
    <div class="container" style="margin-bottom: 150px;">
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-8">
                <!-- Membatasi lebar konten -->
                <div class="d-flex justify-content-between align-items-center px-3">
                    <span class="fs-6 fw-bold">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                            class="bi bi-folder mb-1" viewBox="0 0 16 16">
                            <path
                                d="M9.828 3a2 2 0 0 1 1.414.586l.293.293H14a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h5l.293.293A2 2 0 0 1 9.828 3z" />
                        </svg>
                        BLOG DI <span class="text-primary">{{ strtoupper($category->name) }}</span>
                    </span>
                </div>
                <hr />

                <div class="row row-cols-1 row-cols-md-2 g-4">
                    @foreach ($category->beritas as $berita)
                    <div class="col">
                        <div class="card border-0 rounded shadow-sm h-100">

                            <img src="{{ asset('/storage/' . $berita->image) }}"
                                class="card-img-top rounded-top-custom object-fit-cover w-100"
                                style="height: 250px; max-width: 100%; display: block;">

                            <div class="card-body d-flex flex-column">
                                <p class="text-muted mt-2 flex-grow-1">
                                    {{ Str::limit(strip_tags($berita->description), 100, '...') }}
                                </p>

                                <div class="d-flex justify-content-between align-items-center mt-auto">
                                    <div class="text-muted">
                                        <small>{{ \Carbon\Carbon::parse($berita->tanggal)->translatedFormat('d F Y')
                                            }}</small>
                                    </div>
                                    <a href="{{ route('web.beritas.show', $berita->slug) }}"
                                        class="btn btn-outline-primary btn-sm fw-bold px-3 py-2 rounded-pill shadow-sm"
                                        style="transition: all 0.3s ease-in-out;">
                                        Baca Selengkapnya →
                                    </a>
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

                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="d-flex justify-content-center mt-4">
                    {{ $category->beritas()->paginate(6)->links() }}
                </div>
            </div>
        </div>
    </div>
</div> <!-- Tutup elemen root -->