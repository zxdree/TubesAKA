<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'QuickSort Analyzer — Versi Sederhana')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col antialiased">

    <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 h-14 flex items-center justify-between gap-4">
            <div class="flex items-center gap-2.5">
                <span class="inline-flex items-center justify-center px-2 py-0.5 rounded bg-slate-900 text-white text-xs font-semibold tracking-wide">AKA</span>
                <span class="font-semibold text-slate-900 text-base">QuickSort Analyzer</span>
            </div>

            <nav class="flex items-center gap-2 text-sm">
                <a href="{{ route('simple.single') }}"
                   class="px-3 py-1.5 rounded-md font-medium {{ request()->routeIs('simple.single') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100' }}">
                    Uji Tunggal
                </a>
                <a href="{{ route('simple.benchmark') }}"
                   class="px-3 py-1.5 rounded-md font-medium {{ request()->routeIs('simple.benchmark') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100' }}">
                    Pembanding &amp; Grafik
                </a>
                <a href="{{ route('page.single') }}"
                   class="px-3 py-1.5 rounded-md text-slate-500 hover:text-slate-900 hover:bg-slate-100 transition">
                    Versi 3D
                </a>
            </nav>
        </div>
    </header>

    <main class="max-w-5xl w-full mx-auto px-4 sm:px-6 py-6 flex-1">
        @yield('content')
    </main>

    <footer class="border-t border-slate-200 bg-white py-3.5 text-center text-xs text-slate-500">
        Tugas Besar Analisis Kompleksitas Algoritma &middot; Dataset: <code class="text-slate-700">StudentsPerformance.csv</code>
    </footer>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    </script>
    @stack('scripts')
</body>
</html>
