<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Analisis Quick Sort - Laravel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-slate-100 text-slate-800 p-6">
    <div class="max-w-6xl mx-auto space-y-6">
        <!-- Header -->
        <div class="bg-white p-6 rounded-xl shadow">
            <h1 class="text-2xl font-bold text-slate-900">Analisis Kompleksitas Quick Sort: Iteratif vs Rekursif</h1>
            <p class="text-sm text-slate-500 mt-1">Sumber Data: <code>StudentsPerformance.csv</code> (Tanpa Database)</p>
        </div>

        <!-- Panel Kontrol -->
        <div class="bg-white p-6 rounded-xl shadow space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div>
                    <label class="block text-sm font-semibold mb-1">1. Algoritma</label>
                    <select id="algo" class="w-full border rounded-lg p-2">
                        <option value="both">Bandingkan Keduanya</option>
                        <option value="iterative">Quick Sort Iteratif (Stack)</option>
                        <option value="recursive">Quick Sort Rekursif</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1">2. Ukuran Input (N)</label>
                    <input type="number" id="size" value="1000" min="10" max="5000" class="w-full border rounded-lg p-2">
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1">3. Kondisi Awal Data</label>
                    <select id="scenario" class="w-full border rounded-lg p-2">
                        <option value="random">Acak (Data Asli CSV)</option>
                        <option value="sorted">Sudah Terurut</option>
                        <option value="nearly_sorted">Hampir Terurut (90%)</option>
                        <option value="reversed">Terurut Terbalik</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1">4. Urutkan Berdasarkan</label>
                    <select id="sort_by" class="w-full border rounded-lg p-2">
                        <option value="final_score" selected>Nilai Akhir (Rata-rata)</option>
                        <option value="math">Nilai Math</option>
                        <option value="reading">Nilai Reading</option>
                        <option value="writing">Nilai Writing</option>
                        <option value="id">ID Siswa</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1">5. Arah Urutan</label>
                    <select id="order" class="w-full border rounded-lg p-2">
                        <option value="desc" selected>Terbesar ke Terkecil (DESC)</option>
                        <option value="asc">Terkecil ke Terbesar (ASC)</option>
                    </select>
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <button onclick="runSingle()" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-lg">Uji Tunggal & Lihat Data</button>
                <button onclick="runBenchmark()" class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2 px-6 rounded-lg">Benchmark Tabel & Grafik</button>
            </div>
        </div>

        <!-- Hasil Uji Tunggal -->
        <div id="singleResult" class="hidden bg-white p-6 rounded-xl shadow space-y-4">
            <h2 class="text-lg font-bold">Hasil Eksekusi Tunggal</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg">
                    <div class="text-sm text-blue-700">Running Time Iteratif (Stack Eksplisit)</div>
                    <div id="resIter" class="text-2xl font-bold text-blue-900">-</div>
                </div>
                <div class="p-4 bg-amber-50 border border-amber-200 rounded-lg">
                    <div class="text-sm text-amber-700">Running Time Rekursif</div>
                    <div id="resRec" class="text-2xl font-bold text-amber-900">-</div>
                </div>
            </div>
            <div>
                <h3 class="text-sm font-semibold mb-2">Preview 25 Data Teratas Hasil Pengurutan:</h3>
                <div class="overflow-x-auto max-h-72 border rounded-lg">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-100 sticky top-0">
                            <tr>
                                <th class="p-2">ID</th>
                                <th class="p-2">Gender</th>
                                <th class="p-2">Math</th>
                                <th class="p-2">Reading</th>
                                <th class="p-2">Writing</th>
                                <th class="p-2">Nilai Akhir</th>
                            </tr>
                        </thead>
                        <tbody id="previewTable"></tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Tabel & Grafik Benchmark -->
        <div id="benchResult" class="hidden bg-white p-6 rounded-xl shadow grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-5">
                <h2 class="text-lg font-bold mb-3">Tabel Perbandingan Running Time</h2>
                <table class="w-full text-sm border rounded-lg overflow-hidden">
                    <thead class="bg-slate-800 text-white">
                        <tr>
                            <th class="p-2 text-left">Input (N)</th>
                            <th class="p-2 text-right">Iteratif (ms)</th>
                            <th class="p-2 text-right">Rekursif (ms)</th>
                        </tr>
                    </thead>
                    <tbody id="benchTable" class="divide-y"></tbody>
                </table>
            </div>
            <div class="lg:col-span-7">
                <h2 class="text-lg font-bold mb-3">Grafik Running Time</h2>
                <canvas id="benchChart"></canvas>
            </div>
        </div>
    </div>

    <script>
        let chartInstance = null;
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        async function runSingle() {
            const sortBy = document.getElementById('sort_by').value;
            const payload = {
                mode: 'single',
                algo: document.getElementById('algo').value,
                size: document.getElementById('size').value,
                scenario: document.getElementById('scenario').value,
                sort_by: sortBy,
                order: document.getElementById('order').value
            };

            const res = await fetch("{{ route('quicksort.single') }}", {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify(payload)
            });
            const data = await res.json();

            document.getElementById('singleResult').classList.remove('hidden');
            document.getElementById('resIter').innerText = data.iterative_ms !== undefined ? `${data.iterative_ms} ms` : 'Tidak dijalankan';
            document.getElementById('resRec').innerText = data.recursive_error ? data.recursive_error : (data.recursive_ms !== undefined ? `${data.recursive_ms} ms` : 'Tidak dijalankan');

            const highlight = (col) => sortBy === col ? 'font-bold text-blue-700 bg-blue-50' : '';

            const tbody = document.getElementById('previewTable');
            tbody.innerHTML = (data.sorted_sample || []).map(row => `
                <tr class="border-t">
                    <td class="p-2 ${highlight('id')}">${row.id}</td>
                    <td class="p-2">${row.gender}</td>
                    <td class="p-2 ${highlight('math')}">${row.math}</td>
                    <td class="p-2 ${highlight('reading')}">${row.reading}</td>
                    <td class="p-2 ${highlight('writing')}">${row.writing}</td>
                    <td class="p-2 ${highlight('final_score')}">${row.final_score}</td>
                </tr>
            `).join('');
        }

        async function runBenchmark() {
            const payload = {
                mode: 'benchmark',
                scenario: document.getElementById('scenario').value,
                sort_by: document.getElementById('sort_by').value,
                order: document.getElementById('order').value
            };

            const res = await fetch("{{ route('quicksort.benchmark') }}", {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify(payload)
            });
            const data = await res.json();

            document.getElementById('benchResult').classList.remove('hidden');
            const rows = data.benchmark;

            document.getElementById('benchTable').innerHTML = rows.map(r => `
                <tr>
                    <td class="p-2 font-medium">${r.n}</td>
                    <td class="p-2 text-right text-blue-700 font-semibold">${r.iterative_ms}</td>
                    <td class="p-2 text-right text-amber-700 font-semibold">${r.recursive_ms ?? 'Stack Limit'}</td>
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
</body>
</html>