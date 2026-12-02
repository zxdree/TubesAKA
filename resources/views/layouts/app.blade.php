<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Analisis Quick Sort - Tugas Besar AKA')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen flex flex-col">

    <!-- NAVBAR -->
    <nav class="bg-slate-900 text-white shadow-md sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <!-- Brand / Logo -->
                <div class="flex items-center space-x-3">
                    <span class="bg-blue-600 text-white font-bold px-2.5 py-1 rounded-lg text-sm">AKA</span>
                    <span class="font-bold text-lg tracking-tight">QuickSort Analyzer</span>
                </div>

                <!-- Menu Navigasi -->
                <div class="flex space-x-2">
                    <a href="{{ route('page.single') }}"
                       class="px-4 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('page.single') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        1. Uji Tunggal
                    </a>
                    <a href="{{ route('page.benchmark') }}"
                       class="px-4 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('page.benchmark') ? 'bg-emerald-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        2. Benchmark & Grafik
                    </a>
                    <a href="{{ route('page.create') }}"
                       class="px-4 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('page.create') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        3. Input Data CSV
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- KONTEN UTAMA -->
    <main class="max-w-6xl w-full mx-auto p-6 flex-1">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="bg-white border-t py-4 text-center text-xs text-slate-500">
        Tugas Besar Analisis Kompleksitas Algoritma &bull; Dataset: <code>StudentsPerformance.csv</code>
    </footer>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    </script>
    @stack('scripts')
</body>
</html>