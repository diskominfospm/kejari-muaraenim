<div class="col-8 col-lg-4">
    <div class="card border-0 rounded shadow-sm h-100">
        <!-- Gambar Berita -->
        <img src="{{ asset('/storage/' . $berita->image) }}"
            class="card-img-top rounded-top-custom object-fit-cover w-100" style="height: 200px;">

        <div class="card-body d-flex flex-column">
            <!-- Judul Berita -->
            <a href="{{ route('web.beritas.show', $berita->slug) }}" class="text-decoration-none text-dark"
                wire:navigate>
                <h6 class="card-title fw-bold">{{ $berita->title }}</h6>
            </a>

            <!-- Deskripsi Singkat -->
            <p class="text-muted mt-2 flex-grow-1">
                {{ Str::limit(html_entity_decode(strip_tags($berita->description)), 100, '...') }}
            </p>

            <div class="d-flex justify-content-between align-items-center mt-auto">
                <!-- Kategori -->
                <div class="text-primary fw-bold">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" class="bi bi-folder-fill me-2"
                        viewBox="0 0 16 16">
                        <path
                            d="M9.828 3a2 2 0 0 1 1.414.586l.293.293H14a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h5l.293.293A2 2 0 0 1 9.828 3z" />
                    </svg>
                    {{ $berita->category->name }}
                </div>

                <!-- Tanggal Publikasi -->
                <div class="text-muted small">
                    {{ \Carbon\Carbon::parse($berita->tanggal)->translatedFormat('d F Y') }}
                </div>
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

            <!-- Tombol "Lihat Selengkapnya" -->
            <a href="{{ route('web.beritas.show', $berita->slug) }}" onclick="updateViewCount('{{ $berita->id }}')"
                class="btn btn-outline-primary btn-sm fw-bold px-3 py-1 mt-3 rounded-pill shadow-sm"
                style="font-size: 0.85rem; width: auto; white-space: nowrap; transition: all 0.3s ease-in-out;">
                Baca Selengkapnya →
            </a>
        </div>
    </div>
</div>

<script>
    function updateViewCount(beritaId) {
        fetch(`/update-view-count/${beritaId}`, { method: 'POST' });
    }
</script>