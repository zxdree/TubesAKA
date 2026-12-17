@extends('layouts.simple')

@section('title', 'Pembanding & Grafik — QuickSort Analyzer')

@section('content')
<div class="space-y-5">

    <!-- Header Ringkas -->
    <section class="bg-white border border-slate-200 rounded-xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Pembanding Multi-Ukuran &amp; Grafik</h1>
            <p class="text-sm text-slate-500 mt-0.5">
                Bandingkan pertumbuhan waktu eksekusi Iteratif vs Rekursif pada 9 titik ukuran input (N = 10 hingga 2.500).
            </p>
        </div>
        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-slate-100 border border-slate-200 text-sm text-slate-700 shrink-0">
            <span>Total Data CSV:</span>
            <strong class="text-slate-900">{{ number_format($totalRows) }}</strong>
        </div>
    </section>

    <!-- Form Parameter Pembanding -->
    <section class="bg-white border border-slate-200 rounded-xl p-5 space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label for="scenario" class="block text-xs font-semibold uppercase tracking-wide text-slate-600 mb-1.5">
                    Kondisi Awal Data
                </label>
                <select id="scenario" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-slate-900 focus:outline-none">
                    <option value="random">Acak (Average Case)</option>
                    <option value="sorted">Sudah Terurut (Worst Case)</option>
                    <option value="nearly_sorted">Hampir Terurut (90%)</option>
                    <option value="reversed">Terurut Terbalik (Worst Case)</option>
                </select>
            </div>

            <div>
                <label for="sort_by" class="block text-xs font-semibold uppercase tracking-wide text-slate-600 mb-1.5">
                    Kolom Acuan
                </label>
                <select id="sort_by" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-slate-900 focus:outline-none">
                    <option value="final_score" selected>Nilai Akhir</option>
                    <option value="math">Math</option>
                    <option value="reading">Reading</option>
                    <option value="writing">Writing</option>
                    <option value="id">ID Siswa</option>
                </select>
            </div>

            <div>
                <label for="order" class="block text-xs font-semibold uppercase tracking-wide text-slate-600 mb-1.5">
                    Arah Urutan
                </label>
                <select id="order" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-slate-900 focus:outline-none">
                    <option value="desc" selected>Terbesar → Terkecil (DESC)</option>
                    <option value="asc">Terkecil → Terbesar (ASC)</option>
                </select>
            </div>
        </div>

        <div id="benchError" class="hidden rounded-lg border border-red-200 bg-red-50 px-3.5 py-2.5 text-sm text-red-700" role="alert"></div>

        <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
            <button type="button" id="btnBenchSimple" onclick="runSimpleBenchmark()"
                    class="inline-flex items-center justify-center rounded-lg bg-slate-900 hover:bg-slate-800 disabled:opacity-60 text-white text-sm font-semibold px-5 py-2.5 transition">
                Mulai Pembandingan
            </button>
            <span class="text-xs text-slate-500">
                Titik uji: 10, 50, 100, 250, 500, 1.000, 1.500, 2.000, 2.500
            </span>
        </div>
    </section>

    <!-- Hasil Tabel & Grafik -->
    <section id="benchResult" class="hidden bg-white border border-slate-200 rounded-xl p-5 grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-5 space-y-2.5">
            <h2 class="text-base font-bold text-slate-900">Tabel Perbandingan (ms)</h2>
            <div class="overflow-x-auto border border-slate-200 rounded-lg">
                <table class="w-full text-sm text-left tabular-nums">
                    <thead class="bg-slate-100 text-slate-600 text-xs uppercase">
                        <tr>
                            <th class="px-3 py-2.5">Input (N)</th>
                            <th class="px-3 py-2.5 text-right">Iteratif</th>
                            <th class="px-3 py-2.5 text-right">Rekursif</th>
                            <th class="px-3 py-2.5 text-right">Rasio</th>
                        </tr>
                    </thead>
                    <tbody id="benchTable" class="divide-y divide-slate-100"></tbody>
                </table>
            </div>
        </div>

        <div class="lg:col-span-7 space-y-2.5">
            <h2 class="text-base font-bold text-slate-900">Grafik Pertumbuhan Waktu Eksekusi</h2>
            <div class="border border-slate-200 rounded-lg p-3 bg-slate-50/50">
                <canvas id="benchChart"></canvas>
            </div>
        </div>
    </section>

</div>
@endsection

@push('scripts')
<script>
    let simpleChart = null;

    async function runSimpleBenchmark() {
        const btn = document.getElementById('btnBenchSimple');
        const errBox = document.getElementById('benchError');

        errBox.classList.add('hidden');
        errBox.textContent = '';
        btn.disabled = true;
        btn.textContent = 'Memproses...';

        const payload = {
            scenario: document.getElementById('scenario').value,
            sort_by: document.getElementById('sort_by').value,
            order: document.getElementById('order').value
        };

        try {
            const res = await fetch("{{ route('quicksort.benchmark') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify(payload)
            });

            const data = await res.json();
            if (!res.ok) {
                errBox.textContent = 'Input tidak valid: ' + (data.message || 'Periksa kembali parameter pembandingan.');
                errBox.classList.remove('hidden');
                return;
            }

            const rows = data.benchmark || [];
            document.getElementById('benchResult').classList.remove('hidden');

            document.getElementById('benchTable').innerHTML = rows.map(r => {
                const ratio = (r.recursive_ms !== null && Number(r.iterative_ms) > 0)
                    ? `${(Number(r.recursive_ms) / Number(r.iterative_ms)).toFixed(2)}x`
                    : '-';
                const recText = r.recursive_ms === null
                    ? '<span class="text-red-600 font-semibold">Stack Limit</span>'
                    : `<span class="text-amber-700 font-semibold">${r.recursive_ms}</span>`;

                return `
                    <tr class="hover:bg-slate-50">
                        <td class="px-3 py-2 font-medium text-slate-800">${Number(r.n).toLocaleString()}</td>
                        <td class="px-3 py-2 text-right font-semibold text-blue-700">${r.iterative_ms}</td>
                        <td class="px-3 py-2 text-right">${recText}</td>
                        <td class="px-3 py-2 text-right text-slate-600">${ratio}</td>
                    </tr>
                `;
            }).join('');

            const ctx = document.getElementById('benchChart').getContext('2d');
            if (simpleChart) simpleChart.destroy();

            simpleChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: rows.map(r => r.n),
                    datasets: [
                        {
                            label: 'Iteratif (Stack Eksplisit) [ms]',
                            data: rows.map(r => r.iterative_ms),
                            borderColor: '#1d4ed8',
                            backgroundColor: '#1d4ed8',
                            borderWidth: 2.2,
                            pointRadius: 3.5,
                            tension: 0.2
                        },
                        {
                            label: 'Rekursif [ms]',
                            data: rows.map(r => r.recursive_ms),
                            borderColor: '#d97706',
                            backgroundColor: '#d97706',
                            borderWidth: 2.2,
                            borderDash: [5, 4],
                            pointRadius: 3.5,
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
        } catch (err) {
            errBox.textContent = 'Gagal menghubungi server pembandingan.';
            errBox.classList.remove('hidden');
        } finally {
            btn.disabled = false;
            btn.textContent = 'Mulai Pembandingan';
        }
    }
</script>
@endpush
