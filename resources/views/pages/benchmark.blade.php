@extends('layouts.app')

@section('title', 'Benchmark & Grafik — QuickSort Analyzer')
@section('page_id', 'benchmark')

@section('content')
    <!-- HERO TELEMETRY PANE -->
    <section class="rk-glass rounded-[1.4rem] p-6 md:p-7 rk-rise">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-5">
            <div class="space-y-3">
                <p class="rk-eyebrow m-0">
                    <span class="rk-dot rk-dot-aqua"></span>
                    Modul 02 &middot; Benchmark Multi-Ukuran
                </p>
                <h1 class="rk-display text-5xl sm:text-6xl m-0">
                    KURVA PERTUMBUHAN <em class="rk-accent">KOMPLEKSITAS</em>
                </h1>
                <p class="text-base text-[var(--color-text-muted)] m-0 leading-relaxed max-w-2xl">
                    Uji otomatis pertumbuhan waktu eksekusi pada ukuran input <strong class="text-[var(--color-text-body)]">N = 10 hingga N = 2.500</strong>,
                    lalu bandingkan grafik kurva 2D dengan batang 3D di samping kanan.
                </p>
            </div>

            <div class="rk-chip shrink-0">
                <span class="rk-dot rk-dot-lime"></span>
                <span>Total CSV:</span>
                <strong class="text-[var(--color-accent)]">{{ number_format($totalRows) }}</strong>
            </div>
        </div>
    </section>

    <!-- KONTROL BENCHMARK -->
    <section class="rk-glass rounded-[1.4rem] p-6 space-y-5 rk-rise rk-rise-d1">
        <div class="rk-eyebrow">
            <span class="rk-dot rk-dot-lime"></span>
            Konfigurasi Skenario Uji
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label for="scenario" class="rk-label">Kondisi Awal Data</label>
                <select id="scenario" class="rk-select">
                    <option value="random">Acak (Average Case)</option>
                    <option value="sorted">Sudah Terurut (Worst Case)</option>
                    <option value="nearly_sorted">Hampir Terurut (90%)</option>
                    <option value="reversed">Terurut Terbalik (Worst Case)</option>
                </select>
            </div>
            <div>
                <label for="sort_by" class="rk-label">Kolom Acuan</label>
                <select id="sort_by" class="rk-select">
                    <option value="final_score" selected>Nilai Akhir</option>
                    <option value="math">Nilai Math</option>
                    <option value="reading">Nilai Reading</option>
                    <option value="writing">Nilai Writing</option>
                </select>
            </div>
            <div>
                <label for="order" class="rk-label">Arah Urutan</label>
                <select id="order" class="rk-select">
                    <option value="desc" selected>DESC (Terbesar ke Terkecil)</option>
                    <option value="asc">ASC (Terkecil ke Terbesar)</option>
                </select>
            </div>
        </div>

        <div id="benchError" class="hidden rk-alert rk-alert-error" role="alert"></div>

        <div class="flex flex-wrap items-center justify-between gap-4 pt-1">
            <button type="button" onclick="runBenchmark()" id="btnBench" class="rk-lamp">
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/></svg>
                <span>Mulai Benchmark</span>
            </button>
            <span class="text-sm text-[var(--color-text-muted)]">
                9 titik uji: N = 10, 50, 100, 250, 500, 1000, 1500, 2000, 2500.
            </span>
        </div>
    </section>

    <!-- TABEL & GRAFIK -->
    <section id="benchResult" class="hidden rk-glass rounded-[1.4rem] p-6 space-y-6 rk-rise rk-rise-d2">
        <div class="space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="rk-display text-3xl m-0">GRAFIK WAKTU EKSEKUSI</h2>
                <div class="flex items-center gap-4 text-sm text-[var(--color-text-muted)]">
                    <span class="inline-flex items-center gap-1.5"><span class="rk-dot rk-dot-aqua"></span>Iteratif</span>
                    <span class="inline-flex items-center gap-1.5"><span class="rk-dot rk-dot-lime"></span>Rekursif</span>
                </div>
            </div>
            <div class="rk-stat-card p-4">
                <canvas id="benchChart"></canvas>
            </div>
        </div>

        <div class="space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="rk-display text-3xl m-0">TABEL PERBANDINGAN (MS)</h2>
                <span class="text-sm text-[var(--color-text-muted)]">9 Titik Uji</span>
            </div>
            <div class="rk-table-wrap">
                <table class="rk-table">
                    <thead>
                        <tr>
                            <th>Input (N)</th>
                            <th class="text-right">Iteratif (ms)</th>
                            <th class="text-right">Rekursif (ms)</th>
                        </tr>
                    </thead>
                    <tbody id="benchTable"></tbody>
                </table>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    let chartInstance = null;
    let lastBenchRows = null;

    const benchScenarioEl = document.getElementById('scenario');
    const benchOrderEl = document.getElementById('order');

    function syncBenchStage() {
        window.QuickSortStage?.applyScenario(benchScenarioEl.value, benchOrderEl.value);
    }
    benchScenarioEl.addEventListener('change', syncBenchStage);
    benchOrderEl.addEventListener('change', syncBenchStage);

    function getChartPalette() {
        const styles = getComputedStyle(document.documentElement);
        const isDark = document.documentElement.dataset.stTheme === 'dark';
        return {
            text: styles.getPropertyValue('--color-text-muted').trim() || (isDark ? '#a9dedb' : '#0f6070'),
            grid: isDark ? 'rgba(127, 227, 224, 0.14)' : 'rgba(15, 96, 112, 0.12)',
            iter: isDark ? '#20b8c4' : '#0f6070',
            rec: isDark ? '#a6e45a' : '#6fbf2b',
        };
    }

    function renderChart(rows) {
        const ctx = document.getElementById('benchChart').getContext('2d');
        if (chartInstance) chartInstance.destroy();
        const palette = getChartPalette();

        chartInstance = new Chart(ctx, {
            type: 'line',
            data: {
                labels: rows.map(r => r.n),
                datasets: [
                    {
                        label: 'Iteratif (Stack Eksplisit) [ms]',
                        data: rows.map(r => r.iterative_ms),
                        borderColor: palette.iter,
                        backgroundColor: palette.iter,
                        borderWidth: 2.5,
                        pointRadius: 4,
                        tension: 0.25
                    },
                    {
                        label: 'Rekursif [ms]',
                        data: rows.map(r => r.recursive_ms),
                        borderColor: palette.rec,
                        backgroundColor: palette.rec,
                        borderWidth: 2.5,
                        borderDash: [6, 4],
                        pointRadius: 4,
                        tension: 0.25
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        labels: {
                            color: palette.text,
                            font: { family: "'IBM Plex Mono', monospace", size: 12 }
                        }
                    }
                },
                scales: {
                    x: {
                        title: {
                            display: true,
                            text: 'Ukuran Input (N)',
                            color: palette.text,
                            font: { family: "'IBM Plex Mono', monospace", weight: '600', size: 12 }
                        },
                        ticks: { color: palette.text, font: { family: "'IBM Plex Mono', monospace", size: 12 } },
                        grid: { color: palette.grid }
                    },
                    y: {
                        title: {
                            display: true,
                            text: 'Running Time (ms)',
                            color: palette.text,
                            font: { family: "'IBM Plex Mono', monospace", weight: '600', size: 12 }
                        },
                        beginAtZero: true,
                        ticks: { color: palette.text, font: { family: "'IBM Plex Mono', monospace", size: 12 } },
                        grid: { color: palette.grid }
                    }
                }
            }
        });
    }

    window.addEventListener('rk:themechange', () => {
        if (lastBenchRows) renderChart(lastBenchRows);
    });

    async function runBenchmark() {
        const btn = document.getElementById('btnBench');
        const errBox = document.getElementById('benchError');
        errBox.classList.add('hidden');
        btn.disabled = true;
        btn.querySelector('span').textContent = 'Memproses...';
        window.rkPlayTone?.(480, 0.05, 'triangle', 0.035);

        const payload = {
            scenario: benchScenarioEl.value,
            sort_by: document.getElementById('sort_by').value,
            order: benchOrderEl.value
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
                errBox.textContent = 'Input tidak valid: ' + (data.message || 'Periksa kembali parameter benchmark.');
                errBox.classList.remove('hidden');
                return;
            }

            document.getElementById('benchResult').classList.remove('hidden');
            const rows = data.benchmark;
            lastBenchRows = rows;

            document.getElementById('benchTable').innerHTML = rows.map(r => `
                <tr>
                    <td class="font-semibold">${r.n}</td>
                    <td class="text-right font-semibold text-[var(--color-accent)]">${r.iterative_ms}</td>
                    <td class="text-right font-semibold ${r.recursive_ms === null ? 'text-[var(--color-denied)]' : 'text-[var(--color-lamp)]'}">
                        ${r.recursive_ms ?? 'Stack Limit'}
                    </td>
                </tr>
            `).join('');

            renderChart(rows);
            window.QuickSortStage?.showBenchmarkResults(rows);
            window.rkPlayTone?.(700, 0.08, 'sine', 0.04);
        } catch (err) {
            errBox.textContent = 'Gagal menjalankan benchmark pada server.';
            errBox.classList.remove('hidden');
        } finally {
            btn.disabled = false;
            btn.querySelector('span').textContent = 'Mulai Benchmark';
        }
    }
</script>
@endpush
