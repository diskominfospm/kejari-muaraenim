<footer class="footer bg-light py-4 border-top">
    <div class="container">
        <div class="row g-4">
            @php
            $footerSettings = \App\Models\Setting::where('name', 'footer_settings')->first();
            $settings = [];

            if ($footerSettings && !empty($footerSettings->value)) {
            $decoded = is_string($footerSettings->value) ? json_decode($footerSettings->value, true) :
            $footerSettings->value;

            if (json_last_error() !== JSON_ERROR_NONE) {
            dd('JSON Error:', json_last_error_msg(), $footerSettings->value);
            }

            if (is_array($decoded)) {
            $settings = collect($decoded)->pluck('value', 'key')->toArray();
            }
            }
            @endphp

            <!-- Company Info -->
            <div class="col-md-4 text-md-start text-center">
                <p class="fw-bold"><i class="fa-solid fa-gavel me-2"></i> Kejaksaan Negeri Muara Enim</p>
                <p class="fw-bold"><i class="fa-solid fa-location-dot me-2"></i>
                    {{ $settings['address'] ?? 'Alamat belum diatur' }}
                </p>
                <p class="fw-bold"><i class="fa-solid fa-phone me-2"></i> Telepon:
                    {{ $settings['phone'] ?? 'Nomor belum diatur' }}
                </p>
                <p class="fw-bold"><i class="fa-solid fa-envelope me-2"></i> Email:
                    <a href="mailto:{{ $settings['email'] ?? '#' }}" class="text-decoration-none text-dark">
                        {{ $settings['email'] ?? 'Email belum diatur' }}
                    </a>
                </p>
            </div>

            <!-- Quick Links -->
            <div class="col-md-4 text-md-start text-center">
                <h5 class="fw-bold text-uppercase border-bottom pb-2 d-inline-block">Tautan Cepat</h5>
                <ul class="list-unstyled mt-3">
                    <li><a href="/" class="text-decoration-none text-dark d-block py-1">Beranda</a></li>
                    <li><a href="/navigation/profil" class="text-decoration-none text-dark d-block py-1">Tentang
                            Kami</a></li>
                    <li><a href="/category/berita" class="text-decoration-none text-dark d-block py-1">Blog</a></li>
                </ul>
            </div>

            <!-- Social Media -->
            <div class="col-md-4 text-md-start text-center">
                <h5 class="fw-bold text-uppercase border-bottom pb-2 d-inline-block">Sosial Media Kami</h5>
                <div class="d-flex flex-wrap justify-content-md-start justify-content-center gap-3 mt-3">
                    @if(!empty($settings['facebook']))
                    <a href="{{ $settings['facebook'] }}"
                        class="d-flex align-items-center gap-2 text-dark text-decoration-none fw-bold">
                        <i class="fa-brands fa-facebook fs-5"></i> Facebook
                    </a>
                    @endif

                    @if(!empty($settings['twitter']))
                    <a href="{{ $settings['twitter'] }}"
                        class="d-flex align-items-center gap-2 text-dark text-decoration-none fw-bold">
                        <i class="fa-brands fa-x fs-5"></i> Twitter
                    </a>
                    @endif

                    @if(!empty($settings['instagram']))
                    <a href="{{ $settings['instagram'] }}"
                        class="d-flex align-items-center gap-2 text-dark text-decoration-none fw-bold">
                        <i class="fa-brands fa-instagram fs-5"></i> Instagram
                    </a>
                    @endif

                    @if(!empty($settings['linkedin']))
                    <a href="{{ $settings['linkedin'] }}"
                        class="d-flex align-items-center gap-2 text-dark text-decoration-none fw-bold">
                        <i class="fa-brands fa-linkedin fs-5"></i> LinkedIn
                    </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Copyright -->
        <div class="text-center mt-4 pt-3 border-top">
            <small>&copy; {{ date('Y') }}. Kejari Muara Enim - Diskominfo Muara Enim.</small>
        </div>
    </div>
</footer>