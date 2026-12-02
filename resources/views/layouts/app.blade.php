<!DOCTYPE html>
<html lang="id" data-st-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'QuickSort Analyzer — Tugas Besar AKA')</title>

    <script>
        (function () {
            try {
                var t = localStorage.getItem('rk-theme');
                if (t !== 'light' && t !== 'dark') {
                    t = 'light';
                }
                document.documentElement.dataset.stTheme = t;
            } catch (e) {}
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Big+Shoulders+Display:wght@700;800&family=IBM+Plex+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="{{ asset('css/rk-theme.css') }}">

    <script type="importmap">
        {
            "imports": {
                "three": "https://cdn.jsdelivr.net/npm/three@0.170.0/build/three.module.js",
                "three/addons/": "https://cdn.jsdelivr.net/npm/three@0.170.0/examples/jsm/"
            }
        }
    </script>
</head>
<body class="flex flex-col min-h-screen" data-page="@yield('page_id', 'single')">

    <!-- FLOATING FULL-WIDTH PILL NAVBAR -->
    <header class="rk-header">
        <nav aria-label="Navigasi Utama" class="rk-glass rk-nav-shell">
            <a href="{{ route('page.single') }}" class="rk-brand">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" aria-hidden="true" class="shrink-0">
                    <rect x="2" y="13" width="4" height="9" rx="1.2" fill="var(--color-accent)"/>
                    <rect x="8" y="4" width="4" height="18" rx="1.2" fill="var(--color-lamp)"/>
                    <rect x="14" y="9" width="4" height="13" rx="1.2" fill="var(--color-accent)" opacity="0.75"/>
                    <path d="M20 3V21" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-dasharray="2 2" opacity="0.5"/>
                </svg>
                <span class="rk-brand-title">QUICKSORT <span class="rk-accent">AKA</span></span>
            </a>

            <ul class="hidden lg:flex items-center gap-4 list-none m-0 p-0">
                <li>
                    <a href="{{ route('page.single') }}"
                       class="rk-nav-link"
                       aria-current="{{ request()->routeIs('page.single') ? 'page' : 'false' }}">
                        <span class="rk-dot {{ request()->routeIs('page.single') ? 'rk-dot-lime' : 'rk-dot-aqua opacity-50' }}"></span>
                        01. Uji Tunggal
                    </a>
                </li>
                <li>
                    <a href="{{ route('page.benchmark') }}"
                       class="rk-nav-link"
                       aria-current="{{ request()->routeIs('page.benchmark') ? 'page' : 'false' }}">
                        <span class="rk-dot {{ request()->routeIs('page.benchmark') ? 'rk-dot-lime' : 'rk-dot-aqua opacity-50' }}"></span>
                        02. Benchmark &amp; Grafik
                    </a>
                </li>
                <li>
                    <a href="{{ route('page.create') }}"
                       class="rk-nav-link"
                       aria-current="{{ request()->routeIs('page.create') ? 'page' : 'false' }}">
                        <span class="rk-dot {{ request()->routeIs('page.create') ? 'rk-dot-lime' : 'rk-dot-aqua opacity-50' }}"></span>
                        03. Input Data CSV
                    </a>
                </li>
            </ul>

            <div class="flex items-center gap-2">
                <button type="button"
                        id="rk-sound-toggle"
                        aria-label="Efek suara antarmuka"
                        aria-pressed="true"
                        data-sound-state="on"
                        class="rk-icon-btn rk-glass"
                        title="Toggle Sound FX">
                    <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="rk-theme-icon rk-sound-on" aria-hidden="true">
                        <path d="M11 4.702a.705.705 0 0 0-1.203-.498L6.413 7.587A1.4 1.4 0 0 1 5.416 8H3a1 1 0 0 0-1 1v6a1 1 0 0 0 1 1h2.416a1.4 1.4 0 0 1 .997.413l3.383 3.384A.705.705 0 0 0 11 19.298z"/>
                        <path d="M16 9a5 5 0 0 1 0 6"/>
                    </svg>
                    <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="rk-theme-icon rk-sound-off" aria-hidden="true">
                        <path d="M11 4.702a.7.7 0 0 0-1.203-.498L6.413 7.587A1.4 1.4 0 0 1 5.416 8H3a1 1 0 0 0-1 1v6a1 1 0 0 0 1 1h2.416a1.4 1.4 0 0 1 .997.413l3.383 3.384A.7.7 0 0 0 11 19.298z"/>
                        <path d="m16.5 14.5 5-5"/><path d="m16.5 9.5 5 5"/>
                    </svg>
                </button>

                <button type="button"
                        id="rk-theme-toggle"
                        aria-label="Ubah tema terang atau gelap"
                        class="rk-icon-btn rk-glass"
                        title="Toggle Light / Dark Mode">
                    <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="rk-theme-icon rk-theme-sun" aria-hidden="true">
                        <circle cx="12" cy="12" r="4"/>
                        <path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/>
                        <path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/>
                    </svg>
                    <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="rk-theme-icon rk-theme-moon" aria-hidden="true">
                        <path d="M20.985 12.486a9 9 0 1 1-9.473-9.472c.405-.022.617.46.402.803a6 6 0 0 0 8.268 8.268c.344-.215.825-.004.803.401"/>
                    </svg>
                </button>

                <button type="button"
                        id="rk-menu-open"
                        aria-label="Buka menu navigasi"
                        class="lg:hidden rk-icon-btn rk-glass">
                    <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 5h16"/><path d="M4 12h16"/><path d="M4 19h16"/>
                    </svg>
                </button>
            </div>
        </nav>
    </header>

    <!-- MOBILE NAVIGATION DRAWER -->
    <aside id="rk-mobile-drawer" class="rk-mobile-drawer rk-glass p-6 flex flex-col gap-5" aria-hidden="true" aria-label="Menu Mobile">
        <div class="flex items-center justify-between border-b border-[var(--color-border)] pb-3">
            <span class="rk-brand-title">QUICKSORT <span class="rk-accent">AKA</span></span>
            <button type="button" id="rk-menu-close" class="rk-icon-btn rk-glass" aria-label="Tutup menu">
                <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>
        <nav class="flex flex-col gap-2">
            <a href="{{ route('page.single') }}" class="rk-nav-link text-base" aria-current="{{ request()->routeIs('page.single') ? 'page' : 'false' }}">01. Uji Tunggal</a>
            <a href="{{ route('page.benchmark') }}" class="rk-nav-link text-base" aria-current="{{ request()->routeIs('page.benchmark') ? 'page' : 'false' }}">02. Benchmark &amp; Grafik</a>
            <a href="{{ route('page.create') }}" class="rk-nav-link text-base" aria-current="{{ request()->routeIs('page.create') ? 'page' : 'false' }}">03. Input Data CSV</a>
        </nav>
    </aside>

    <!-- FULL-WIDTH WORKSPACE: PANEL KIRI + 3D STAGE TERBUKA FULL-VIEWPORT TANPA TERPOTONG -->
    <main class="w-full px-4 md:px-6 py-5 md:py-6 flex-1 pointer-events-none">
        <div class="w-full lg:w-[50%] relative z-10 space-y-6 pb-8 pointer-events-auto">
            @yield('content')
        </div>

        <!-- GRAFIK BATANG 3D CEKUNG TERBUKA (FULL-VIEWPORT TANPA PANEL & TANPA SEAM TERPOTONG) -->
        <div class="rk-stage-open pointer-events-auto" aria-label="Visualisasi 3D QuickSort">
            <div id="rk-stage" class="rk-stage">
                <canvas id="rk-stage-canvas" class="rk-stage-canvas"></canvas>
            </div>

            <div class="rk-stage-controls pointer-events-auto">
                <span class="rk-chip text-xs">
                    <span class="rk-dot rk-dot-lime"></span>
                    <span id="rk-stage-status">RANDOM &middot; DESC</span>
                </span>
                <button type="button" id="rk-stage-pulse" class="rk-btn-ghost rk-glass text-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="6 3 20 12 6 21 6 3"/></svg>
                    Simulasi 3D
                </button>
                <button type="button" id="rk-stage-reset" class="rk-btn-ghost rk-glass text-sm" title="Reset posisi kamera">
                    Reset
                </button>
            </div>
        </div>
    </main>

    <!-- COLLAPSIBLE FULL-WIDTH BOTTOM DOCK FOOTER -->
    <footer class="rk-footer-bar">
        <div id="rk-footer-shell" class="rk-footer-shell rk-glass" data-open="false">
            <button type="button"
                    id="rk-footer-hook"
                    class="rk-footer-hook rk-glass"
                    aria-expanded="false"
                    aria-label="Buka ringkasan kompleksitas">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="rk-footer-chevron"><path d="m18 15-6-6-6 6"/></svg>
            </button>

            <div class="rk-footer-drawer">
                <div class="rk-footer-drawer-inner">
                    <div class="p-4 md:p-5 grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                        <div class="space-y-1">
                            <div class="rk-eyebrow"><span class="rk-dot rk-dot-lime"></span>Kompleksitas Teoritis</div>
                            <p class="m-0 text-[var(--color-text-muted)]">
                                Average Case: <strong class="text-[var(--color-text-body)]">O(n log n)</strong> &middot;
                                Worst Case: <strong class="text-[var(--color-denied)]">O(n&sup2;)</strong>
                            </p>
                        </div>
                        <div class="space-y-1">
                            <div class="rk-eyebrow"><span class="rk-dot rk-dot-aqua"></span>Arsitektur Eksekusi</div>
                            <p class="m-0 text-[var(--color-text-muted)]">
                                Iteratif memakai stack eksplisit <code>[$l, $h]</code> vs Rekursif pada Call Stack.
                            </p>
                        </div>
                        <div class="space-y-1">
                            <div class="rk-eyebrow"><span class="rk-dot rk-dot-aqua"></span>Dataset Aktif</div>
                            <p class="m-0 text-[var(--color-text-muted)]">
                                Lokal: <code>storage/app/StudentsPerformance.csv</code>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="rk-footer-strip text-[var(--color-text-muted)]">
                <div class="flex items-center gap-2">
                    <span class="rk-dot rk-dot-lime"></span>
                    <span>Tugas Besar Analisis Kompleksitas Algoritma</span>
                </div>
                <div class="flex items-center gap-4">
                    <span>Dataset: <code>StudentsPerformance.csv</code></span>
                </div>
            </div>
        </div>
    </footer>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    </script>
    <script type="module" src="{{ asset('js/quicksort-stage.js') }}"></script>
    <script src="{{ asset('js/rk-chrome.js') }}"></script>
    @stack('scripts')
</body>
</html>
