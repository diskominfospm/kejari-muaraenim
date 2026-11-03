<div>
    @push('title')
    {{ $navigation->nama_menu }} - Informasi Terkini
    @endpush

    @push('keywords')
    Informasi, Update, Berita
    @endpush

    @push('description')
    {{ Str::limit(strip_tags($navigation->keterangan), 150, '...') }}
    @endpush

    <div class="container mb-5 px-3 px-md-4">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <!-- Navbar -->
                <div class="rounded-bottom p-3 mb-4 sticky-top">
                    <x-utils.nav-bar />
                </div>

                <div class="row justify-content-center">
                    <div class="col-lg-10 col-md-11 col-12">
                        <!-- Card Responsif -->
                        <div class="card border-0 shadow-lg rounded-4 p-3 p-md-4 p-lg-5 w-100">
                            <h2 class="fw-bold text-dark text-uppercase text-center mb-3 fs-sm-6 fs-md-5 fs-lg-4">
                                {{ $navigation->nama_menu }}
                            </h2>
                            <hr class="border-3 border-gradient mx-auto mb-4" />

                            <!-- Konten dari TinyMCE dengan penyesuaian align -->
                            <div class="tiny-content mt-3 fs-6 fs-md-5 lh-lg text-dark">
                                {!! $navigation->keterangan !!}
                            </div>
                        </div>
                    </div>
                </div> <!-- Penutup row -->
            </div>
        </div>
    </div>

    <!-- Tambahan CSS -->
    <style>
        .border-gradient {
            background: linear-gradient(90deg, #ff8c00, #ff3b3b);
            height: 4px;
            width: 40%;
            border-radius: 2px;
        }

        .card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: scale(1.02);
            box-shadow: 0px 10px 25px rgba(0, 0, 0, 0.15);
        }

        /* Pastikan konten dari TinyMCE sejajar dengan editor */
        .tiny-content {
            text-align: justify;
            line-height: 1.8;
        }

        .tiny-content img {
            max-width: 100% !important;
            height: auto !important;
            display: block;
            margin: 10px auto;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .border-gradient {
                width: 60%;
            }

            .card {
                padding: 2rem 1.5rem;
            }

            h2 {
                font-size: 1.4rem !important;
            }

            .fs-6 {
                font-size: 1rem !important;
            }
        }

        /* Perbaikan untuk list pada mobile */
        .tiny-content ul {
            padding-left: 1.25rem;
            /* Kurangi padding pada list utama */
        }

        .tiny-content ul li {
            margin-bottom: 0.4rem;
            /* Spacing yang lebih rapat */
            line-height: 1.5;
        }

        .tiny-content ul li ul {
            padding-left: 1rem;
            /* Kurangi indent pada sub-list untuk mobile */
            margin-top: 0.2rem;
        }

        /* Pastikan line height konsisten */
        .tiny-content ul li,
        .tiny-content ul li ul li {
            line-height: 1.4;
        }

        /* Jarak antara akhir text dan bullet point berikutnya */
        .tiny-content ul li:last-child {
            margin-bottom: 0.2rem;
        }


        /* Untuk device sangat kecil */
        @media (max-width: 480px) {
            .tiny-content ul {
                padding-left: 1rem;
            }

            .tiny-content ul li ul {
                padding-left: 0.75rem;
            }
        }
    </style>
</div> <!-- Penutup root element utama -->
