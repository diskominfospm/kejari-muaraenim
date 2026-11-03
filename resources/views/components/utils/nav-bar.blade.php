@php
$navigations = \App\Models\Navigation::whereNull('parent_id')->with('children')->get();
@endphp

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm w-100">
    <div class="container-fluid ms-0 ps-5">
        <!-- Logo -->
        <a class="navbar-brand fw-bold" href="/">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" width="40" height="auto">
        </a>

        <!-- Mobile Toggle Button -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent"
            aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navbar Content -->
        <div class="collapse navbar-collapse justify-content-start ps-5" id="navbarContent">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link fw-semibold" href="{{ url('/') }}">Home</a>
                </li>

                <!-- Looping Menu dari Database -->
                @foreach ($navigations as $nav)
                <li class="nav-item {{ $nav->children->isNotEmpty() ? 'dropdown' : '' }}">
                    <a class="nav-link fw-semibold {{ $nav->children->isNotEmpty() ? 'dropdown-toggle' : '' }}"
                        href="{{ $nav->children->isNotEmpty() ? '#' : route('web.navigation.show', $nav->slug) }}"
                        @if($nav->children->isNotEmpty()) id="menuDropdown{{ $nav->id }}" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false" @endif>
                        {{ $nav->nama_menu }}
                    </a>
                    @if ($nav->children->isNotEmpty())
                    <ul class="dropdown-menu" aria-labelledby="menuDropdown{{ $nav->id }}">
                        @foreach ($nav->children as $submenu)
                        <li>
                            <a class="dropdown-item" href="{{ route('web.navigation.show', $submenu->slug) }}">
                                {{ $submenu->nama_menu }}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                    @endif
                </li>
                @endforeach

                <!-- Blog Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle fw-semibold" href="#" id="blogDropdown" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        Blog
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="blogDropdown">
                        <li><a class="dropdown-item" href="{{ url('/category/berita') }}">Berita</a></li>
                        <li><a class="dropdown-item" href="{{ url('/category/artikel') }}">Artikel</a></li>
                        <li><a class="dropdown-item" href="{{ url('/category/pengumuman') }}">Pengumuman</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Bootstrap JavaScript Bundle with Popper -->


<script>
    document.addEventListener("DOMContentLoaded", function () {
        function smoothScrollTo(targetId) {
            const targetElement = document.getElementById(targetId);
            if (targetElement) {
                const navbarHeight = document.querySelector(".navbar").offsetHeight || 80;
                const yOffset = -navbarHeight - 20;
                const targetPosition = targetElement.getBoundingClientRect().top + window.scrollY + yOffset;
                window.scrollTo({ top: targetPosition, behavior: "smooth" });
            }
        }

        const urlParams = new URLSearchParams(window.location.search);
        const scrollTo = urlParams.get('scrollTo');
        if (scrollTo) {
            setTimeout(() => smoothScrollTo(scrollTo), 300);
        }

        document.querySelectorAll("a.scroll-link").forEach(link => {
            link.addEventListener("click", function(event) {
                event.preventDefault();
                const targetId = this.getAttribute("href").replace("#", "");
                if (window.location.pathname === "/") {
                    smoothScrollTo(targetId);
                } else {
                    window.location.href = "/?scrollTo=" + targetId;
                }
            });
        });
    });
</script>