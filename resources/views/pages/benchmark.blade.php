@extends('layouts.app')

@section('title', 'Benchmark & Grafik - QuickSort Analyzer')

@section('content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-xl shadow flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Benchmark Multi-Ukuran & Visualisasi Grafik</h1>
            <p class="text-sm text-slate-500 mt-1">Uji pertumbuhan kompleksitas waktu pada ukuran N = 10 hingga N = 2.500 secara otomatis.</p>
        </div>
        <span style = "color: #4C5C2D; font-weight: bold; font-size: 14px; border-color: #4C5C2D;" class="text-xs font-semibold font-blue bg-slate-100 px-3 py-5 rounded-lg border">Total Data CSV: {{ $totalRows }} </span>
    </div>

    <!-- Kontrol Benchmark -->
    <div class="bg-white p-6 rounded-xl shadow grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
        <div>
            <label class="block text-sm font-semibold mb-1">Kondisi Awal Data</label>
            <select id="scenario" class="w-full border rounded-lg p-2">
                <option value="random">Acak (Average Case)</option>
                <option value="sorted">Sudah Terurut (Worst Case)</option>
                <option value="nearly_sorted">Hampir Terurut (90%)</option>
                <option value="reversed">Terurut Terbalik (Worst Case)</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-semibold mb-1">Kolom Acuan</label>
            <select id="sort_by" class="w-full border rounded-lg p-2">
                <option value="final_score" selected>Nilai Akhir</option>
                <option value="math">Nilai Math</option>
                <option value="reading">Nilai Reading</option>
                <option value="writing">Nilai Writing</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-semibold mb-1">Arah Urutan</label>
            <select id="order" class="w-full border rounded-lg p-2">
                <option value="desc" selected>DESC (Terbesar ke Terkecil)</option>
                <option value="asc">ASC (Terkecil ke Terbesar)</option>
            </select>
        </div>
        <div>
            <button onclick="runBenchmark()" id="btnBench" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2 px-4 rounded-lg" style="font-size: 14px; font-weight: bold; bg-color: #4C5C2D; border-color: #4C5C2D;    ">
                Mulai Benchmark
            </button>
        </div>
    </div>

    <!-- Tabel & Grafik -->
    <div id="benchResult" class="hidden bg-white p-6 rounded-xl shadow grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-5">
            <h2 class="text-lg font-bold mb-3">Tabel Perbandingan (ms)</h2>
            <table class="w-full text-sm border rounded-lg overflow-hidden">
                <thead class="bg-slate-800 text-white">
                    <tr>
                        <th class="p-2.5 text-left">Input (N)</th>
                        <th class="p-2.5 text-right">Iteratif (ms)</th>
                        <th class="p-2.5 text-right">Rekursif (ms)</th>
                    </tr>
                </thead>
                <tbody id="benchTable" class="divide-y"></tbody>
            </table>
        </div>
        <div class="lg:col-span-7">
            <h2 class="text-lg font-bold mb-3">Grafik Pertumbuhan Waktu Eksekusi</h2>
            <canvas id="benchChart"></canvas>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let chartInstance = null;

    async function runBenchmark() {
        const btn = document.getElementById('btnBench');
        btn.disabled = true;
        btn.innerText = 'Memproses...';

        const payload = {
            scenario: document.getElementById('scenario').value,
            sort_by: document.getElementById('sort_by').value,
            order: document.getElementById('order').value
        };

        const res = await fetch("{{ route('quicksort.benchmark') }}", {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify(payload)
        });
        const data = await res.json();

        btn.disabled = false;
        btn.innerText = 'Mulai Benchmark';
        if (!res.ok) {
            alert('Input tidak valid: ' + (data.message || 'Periksa kembali parameter benchmark'));
            return;
        }

        document.getElementById('benchResult').classList.remove('hidden');
        const rows = data.benchmark;

        document.getElementById('benchTable').innerHTML = rows.map(r => `
            <tr>
                <td class="p-2.5 font-medium">${r.n}</td>
                <td class="p-2.5 text-right text-blue-700 font-semibold">${r.iterative_ms}</td>
                <td class="p-2.5 text-right text-amber-700 font-semibold">${r.recursive_ms ?? 'Stack Limit'}</td>
            </tr>
        `).join('');

        const ctx = document.getElementById('benchChart').getContext('2d');
        if (chartInstance) chartInstance.destroy();

        chartInstance = new Chart(ctx, {
            type: 'line',
            data: {
                labels: rows.map(r => r.n),
                datasets: [
                    {
                        label: 'Iteratif (Stack Eksplisit) [ms]',
                        data: rows.map(r => r.iterative_ms),
                        borderColor: '#2563eb',
                        backgroundColor: '#2563eb',
                        tension: 0.2
                    },
                    {
                        label: 'Rekursif [ms]',
                        data: rows.map(r => r.recursive_ms),
                        borderColor: '#d97706',
                        backgroundColor: '#d97706',
                        borderDash: [5, 5],
                        tension: 0.2
                    }
                ]
            },
            options: {
                responsive: true,
                scales: {
                    x: { title: { display: true, text: 'Ukuran Input (N)' } },
                    y: { title: { display: true, text: 'Running Time (ms)' }, beginAtZero: true }
                }
            }
        });
    }
</script>
@endpush