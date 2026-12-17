@extends('layouts.app')

@section('title', 'Uji Tunggal — QuickSort Analyzer')
@section('page_id', 'single')

@section('content')
    <!-- HERO TELEMETRY PANE -->
    <section class="rk-glass rounded-[1.4rem] p-6 md:p-7 rk-rise">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-5">
            <div class="space-y-3">
                <p class="rk-eyebrow m-0">
                    <span class="rk-dot rk-dot-lime"></span>
                    Modul 01 &middot; Pengujian Tunggal &amp; Inspeksi
                </p>
                <h1 class="rk-display text-5xl sm:text-6xl m-0">
                    UJI TUNGGAL &amp; <em class="rk-accent">INSPEKSI PARTISI</em>
                </h1>
                <p class="text-base text-[var(--color-text-muted)] m-0 leading-relaxed max-w-2xl">
                    Bandingkan waktu eksekusi Quick Sort <strong class="text-[var(--color-text-body)]">Iteratif (Stack Eksplisit)</strong>
                    dan <strong class="text-[var(--color-text-body)]">Rekursif</strong>, serta amati simulasi partisi 3D secara langsung di kanan.
                </p>
            </div>

            <div class="rk-chip shrink-0">
                <span class="rk-dot rk-dot-aqua"></span>
                <span>Total CSV:</span>
                <strong class="text-[var(--color-accent)]">{{ number_format($totalRows) }}</strong>
            </div>
        </div>
    </section>

    <!-- FORM KONTROL -->
    <section class="rk-glass rounded-[1.4rem] p-6 space-y-5 rk-rise rk-rise-d1">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div class="rk-eyebrow">
                <span class="rk-dot rk-dot-aqua"></span>
                Parameter Eksperimen
            </div>
            <span id="stackWarningChip" class="hidden rk-chip border-[var(--color-denied)] text-[var(--color-denied)]">
                <span class="rk-dot rk-dot-coral"></span>
                Batas rekursi (&gt; 2500 non-acak)
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="algo" class="rk-label">Algoritma</label>
                <select id="algo" class="rk-select">
                    <option value="both">Bandingkan Keduanya</option>
                    <option value="iterative">Quick Sort Iteratif (Stack)</option>
                    <option value="recursive">Quick Sort Rekursif</option>
                </select>
            </div>

            <div>
                <label for="size" class="rk-label">Ukuran Input (N: 10–{{ number_format($totalRows) }})</label>
                <input type="number" id="size" value="{{ min($totalRows, max(10, $totalRows)) }}" min="10" max="{{ number_format($totalRows) }}" class="rk-input">
            </div>

            <div>
                <label for="scenario" class="rk-label">Kondisi Awal Data</label>
                <select id="scenario" class="rk-select">
                    <option value="random">Acak (Data Asli CSV)</option>
                    <option value="sorted">Sudah Terurut</option>
                    <option value="nearly_sorted">Hampir Terurut (90%)</option>
                    <option value="reversed">Terurut Terbalik</option>
                </select>
            </div>

            <div>
                <label for="sort_by" class="rk-label">Urutkan Berdasarkan</label>
                <select id="sort_by" class="rk-select">
                    <option value="final_score" selected>Nilai Akhir (Rata-rata)</option>
                    <option value="math">Nilai Math</option>
                    <option value="reading">Nilai Reading</option>
                    <option value="writing">Nilai Writing</option>
                    <option value="id">ID Siswa</option>
                </select>
            </div>

            <div class="sm:col-span-2">
                <label for="order" class="rk-label">Arah Urutan</label>
                <select id="order" class="rk-select">
                    <option value="desc" selected>Terbesar ke Terkecil (DESC)</option>
                    <option value="asc">Terkecil ke Terbesar (ASC)</option>
                </select>
            </div>
        </div>

        <div id="singleError" class="hidden rk-alert rk-alert-error" role="alert"></div>

        <div class="flex flex-wrap items-center justify-between gap-4 pt-1">
            <button type="button" id="btnRunSingle" onclick="runSingle()" class="rk-lamp">
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="6 3 20 12 6 21 6 3"/></svg>
                <span>Jalankan Pengujian</span>
            </button>
            <span class="text-sm text-[var(--color-text-muted)]">
                Pengukuran memakai <code>hrtime(true)</code> di server PHP.
            </span>
        </div>
    </section>

    <!-- HASIL EKSEKUSI -->
    <section id="singleResult" class="hidden rk-glass rounded-[1.4rem] p-6 space-y-6 rk-rise rk-rise-d2">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="rk-eyebrow">
                <span class="rk-dot rk-dot-lime"></span>
                Telemetri Waktu Eksekusi
            </div>
            <span id="singleMetaBadge" class="rk-chip"></span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="rk-stat-card space-y-2">
                <div class="rk-eyebrow"><span class="rk-dot rk-dot-aqua"></span>Iteratif (Stack)</div>
                <div id="resIter" class="rk-stat-value text-[var(--color-accent)]">-</div>
            </div>
            <div class="rk-stat-card space-y-2">
                <div class="rk-eyebrow"><span class="rk-dot rk-dot-lime"></span>Rekursif</div>
                <div id="resRec" class="rk-stat-value text-[var(--color-lamp)]">-</div>
            </div>
            <div class="rk-stat-card space-y-2">
                <div class="rk-eyebrow"><span class="rk-dot rk-dot-coral"></span>Selisih</div>
                <div id="resDelta" class="rk-selishih-value text-[var(--color-text-body)]">-</div>
            </div>
        </div>

        <div class="space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="rk-display text-3xl m-0">PREVIEW 25 DATA TERATAS</h2>
                <span class="text-sm text-[var(--color-text-muted)]">Kolom acuan ditandai sorotan</span>
            </div>

            <div class="rk-table-wrap max-h-96">
                <table class="rk-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Gender</th>
                            <th>Math</th>
                            <th>Reading</th>
                            <th>Writing</th>
                            <th>Nilai Akhir</th>
                        </tr>
                    </thead>
                    <tbody id="previewTable"></tbody>
                </table>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    const scenarioEl = document.getElementById('scenario');
    const orderEl = document.getElementById('order');
    const sizeEl = document.getElementById('size');
    const algoEl = document.getElementById('algo');
    const warningChip = document.getElementById('stackWarningChip');

    function syncStagePreview() {
        const sc = scenarioEl.value;
        const ord = orderEl.value;
        const sz = Number(sizeEl.value || 0);
        const algo = algoEl.value;

        warningChip.classList.toggle('hidden', !(sc !== 'random' && sz > 2500 && algo !== 'iterative'));

        if (window.QuickSortStage?.applyScenario) {
            window.QuickSortStage.applyScenario(sc, ord);
        }
    }

    scenarioEl.addEventListener('change', syncStagePreview);
    orderEl.addEventListener('change', syncStagePreview);
    sizeEl.addEventListener('input', syncStagePreview);
    algoEl.addEventListener('change', syncStagePreview);

    async function runSingle() {
        const btn = document.getElementById('btnRunSingle');
        const errBox = document.getElementById('singleError');
        const sortBy = document.getElementById('sort_by').value;
        const scenario = scenarioEl.value;
        const order = orderEl.value;
        const algo = algoEl.value;
        const size = Number(sizeEl.value);

        errBox.classList.add('hidden');
        errBox.textContent = '';

        btn.disabled = true;
        btn.querySelector('span').textContent = 'Menjalankan...';
        window.rkPlayTone?.(480, 0.05, 'triangle', 0.035);

        window.QuickSortStage?.playSortPulse(algo, scenario, order);

        try {
            const res = await fetch("{{ route('quicksort.single') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ algo, size, scenario, sort_by: sortBy, order })
            });

            const data = await res.json();

            if (!res.ok) {
                errBox.textContent = 'Input tidak valid: ' + (data.message || 'Periksa kembali parameter pengujian (N antara 10 hingga 10.000).');
                errBox.classList.remove('hidden');
                window.rkPlayTone?.(220, 0.09, 'sawtooth', 0.03);
                return;
            }

            document.getElementById('singleResult').classList.remove('hidden');
            document.getElementById('singleMetaBadge').textContent = `N = ${size.toLocaleString()} · ${scenario.toUpperCase()} · ${order.toUpperCase()}`;

            const resIterEl = document.getElementById('resIter');
            const resRecEl = document.getElementById('resRec');
            const resDeltaEl = document.getElementById('resDelta');

            resIterEl.textContent = data.iterative_ms !== undefined ? `${data.iterative_ms} ms` : '-';

            if (data.recursive_error) {
                resRecEl.textContent = 'Stack Limit';
                resRecEl.className = 'rk-stat-value text-[var(--color-denied)] text-2xl';
                errBox.textContent = data.recursive_error;
                errBox.classList.remove('hidden');
            } else {
                resRecEl.className = 'rk-stat-value text-[var(--color-lamp)]';
                resRecEl.textContent = data.recursive_ms !== undefined ? `${data.recursive_ms} ms` : '-';
            }

            if (data.iterative_ms !== undefined && data.recursive_ms !== undefined && !data.recursive_error) {
                const iter = Number(data.iterative_ms);
                const rec = Number(data.recursive_ms);
                const diff = Math.abs(iter - rec).toFixed(4);
                if (iter < rec) {
                    resDeltaEl.textContent = `Iteratif -${diff} ms`;
                } else if (rec < iter) {
                    resDeltaEl.textContent = `Rekursif -${diff} ms`;
                } else {
                    resDeltaEl.textContent = 'Seimbang';
                }
            } else {
                resDeltaEl.textContent = data.recursive_error ? 'Iteratif Aman' : 'Mode Tunggal';
            }

            const highlight = (col) => sortBy === col ? 'rk-col-highlight' : '';
            document.getElementById('previewTable').innerHTML = (data.sorted_sample || []).map(row => `
                <tr>
                    <td class="${highlight('id')}">${row.id}</td>
                    <td>${row.gender}</td>
                    <td class="${highlight('math')}">${row.math}</td>
                    <td class="${highlight('reading')}">${row.reading}</td>
                    <td class="${highlight('writing')}">${row.writing}</td>
                    <td class="${highlight('final_score')}">${row.final_score}</td>
                </tr>
            `).join('');

            window.rkPlayTone?.(680, 0.08, 'sine', 0.04);
        } catch (err) {
            errBox.textContent = 'Gagal menghubungi server pengujian.';
            errBox.classList.remove('hidden');
        } finally {
            btn.disabled = false;
            btn.querySelector('span').textContent = 'Jalankan Pengujian';
        }
    }
</script>
@endpush
