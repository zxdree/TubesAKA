@extends('layouts.simple')

@section('title', 'Uji Tunggal — QuickSort Analyzer')

@section('content')
<div class="space-y-5">

    <!-- Header Ringkas -->
    <section class="bg-white border border-slate-200 rounded-xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Pengujian Tunggal Quick Sort</h1>
            <p class="text-sm text-slate-500 mt-0.5">
                Bandingkan waktu eksekusi Quick Sort Iteratif (stack eksplisit) dan Rekursif secara langsung.
            </p>
        </div>
        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-slate-100 border border-slate-200 text-sm text-slate-700 shrink-0">
            <span>Total Data CSV:</span>
            <strong class="text-slate-900">{{ number_format($totalRows) }}</strong>
        </div>
    </section>

    <!-- Form Parameter -->
    <section class="bg-white border border-slate-200 rounded-xl p-5 space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <div>
                <label for="algo" class="block text-xs font-semibold uppercase tracking-wide text-slate-600 mb-1.5">
                    Algoritma
                </label>
                <select id="algo" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-slate-900 focus:outline-none">
                    <option value="both">Bandingkan Keduanya</option>
                    <option value="iterative">Iteratif (Stack)</option>
                    <option value="recursive">Rekursif</option>
                </select>
            </div>

            <div>
                <label for="size" class="block text-xs font-semibold uppercase tracking-wide text-slate-600 mb-1.5">
                    Ukuran Input (N)
                </label>
                <input type="number" id="size" value="{{ min(10000, max(10, $totalRows)) }}" min="10" max="10000"
                       class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-slate-900 focus:outline-none">
            </div>

            <div>
                <label for="scenario" class="block text-xs font-semibold uppercase tracking-wide text-slate-600 mb-1.5">
                    Kondisi Awal
                </label>
                <select id="scenario" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-slate-900 focus:outline-none">
                    <option value="random">Acak (Data CSV)</option>
                    <option value="sorted">Sudah Terurut</option>
                    <option value="nearly_sorted">Hampir Terurut (90%)</option>
                    <option value="reversed">Terurut Terbalik</option>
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

        <div id="simpleError" class="hidden rounded-lg border border-red-200 bg-red-50 px-3.5 py-2.5 text-sm text-red-700" role="alert"></div>

        <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
            <button type="button" id="btnRunSimple" onclick="runSimpleSingle()"
                    class="inline-flex items-center justify-center rounded-lg bg-slate-900 hover:bg-slate-800 disabled:opacity-60 text-white text-sm font-semibold px-5 py-2.5 transition">
                Jalankan Pengujian
            </button>
            <span class="text-xs text-slate-500">
                Rentang input N: 10 – 10.000 &middot; Pengukuran: <code>hrtime(true)</code>
            </span>
        </div>
    </section>

    <!-- Hasil Pengujian -->
    <section id="simpleResult" class="hidden bg-white border border-slate-200 rounded-xl p-5 space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="text-base font-bold text-slate-900">Hasil Pengujian</h2>
            <span id="simpleMeta" class="text-xs font-medium text-slate-500"></span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="rounded-lg border border-blue-200 bg-blue-50/70 p-4">
                <div class="text-xs font-semibold text-blue-700">Quick Sort Iteratif (Stack)</div>
                <div id="resIter" class="text-2xl font-bold text-blue-950 mt-1 tabular-nums">-</div>
            </div>
            <div class="rounded-lg border border-amber-200 bg-amber-50/70 p-4">
                <div class="text-xs font-semibold text-amber-700">Quick Sort Rekursif</div>
                <div id="resRec" class="text-2xl font-bold text-amber-950 mt-1 tabular-nums">-</div>
            </div>
            <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                <div class="text-xs font-semibold text-slate-600">Selisih Waktu</div>
                <div id="resDiff" class="text-2xl font-bold text-slate-900 mt-1 tabular-nums">-</div>
            </div>
        </div>

        <div>
            <h3 class="text-sm font-semibold text-slate-800 mb-2">Preview 25 Data Teratas Hasil Pengurutan</h3>
            <div class="overflow-x-auto max-h-80 border border-slate-200 rounded-lg">
                <table class="w-full text-sm text-left tabular-nums">
                    <thead class="bg-slate-100 text-slate-600 text-xs uppercase sticky top-0">
                        <tr>
                            <th class="px-3 py-2.5">ID</th>
                            <th class="px-3 py-2.5">Gender</th>
                            <th class="px-3 py-2.5">Math</th>
                            <th class="px-3 py-2.5">Reading</th>
                            <th class="px-3 py-2.5">Writing</th>
                            <th class="px-3 py-2.5">Nilai Akhir</th>
                        </tr>
                    </thead>
                    <tbody id="previewTable" class="divide-y divide-slate-100"></tbody>
                </table>
            </div>
        </div>
    </section>

</div>
@endsection

@push('scripts')
<script>
    async function runSimpleSingle() {
        const btn = document.getElementById('btnRunSimple');
        const errBox = document.getElementById('simpleError');
        const sortBy = document.getElementById('sort_by').value;
        const size = Number(document.getElementById('size').value);
        const scenario = document.getElementById('scenario').value;
        const order = document.getElementById('order').value;
        const algo = document.getElementById('algo').value;

        errBox.classList.add('hidden');
        errBox.textContent = '';
        btn.disabled = true;
        btn.textContent = 'Menjalankan...';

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
                errBox.textContent = 'Input tidak valid: ' + (data.message || 'Periksa kembali parameter pengujian.');
                errBox.classList.remove('hidden');
                return;
            }

            document.getElementById('simpleResult').classList.remove('hidden');
            document.getElementById('simpleMeta').textContent = `N = ${size.toLocaleString()} · ${scenario.toUpperCase()} · ${order.toUpperCase()}`;

            const resIter = document.getElementById('resIter');
            const resRec = document.getElementById('resRec');
            const resDiff = document.getElementById('resDiff');

            resIter.textContent = data.iterative_ms !== undefined ? `${data.iterative_ms} ms` : 'Tidak dijalankan';

            if (data.recursive_error) {
                resRec.textContent = 'Stack Limit';
                errBox.textContent = data.recursive_error;
                errBox.classList.remove('hidden');
            } else {
                resRec.textContent = data.recursive_ms !== undefined ? `${data.recursive_ms} ms` : 'Tidak dijalankan';
            }

            if (data.iterative_ms !== undefined && data.recursive_ms !== undefined && !data.recursive_error) {
                const diff = Math.abs(Number(data.iterative_ms) - Number(data.recursive_ms)).toFixed(4);
                resDiff.textContent = Number(data.iterative_ms) <= Number(data.recursive_ms)
                    ? `Iteratif -${diff} ms`
                    : `Rekursif -${diff} ms`;
            } else {
                resDiff.textContent = data.recursive_error ? 'Iteratif Aman' : 'Mode Tunggal';
            }

            const hl = (col) => sortBy === col ? 'font-semibold text-blue-700 bg-blue-50/70' : '';
            document.getElementById('previewTable').innerHTML = (data.sorted_sample || []).map(row => `
                <tr class="hover:bg-slate-50">
                    <td class="px-3 py-2 ${hl('id')}">${row.id}</td>
                    <td class="px-3 py-2">${row.gender}</td>
                    <td class="px-3 py-2 ${hl('math')}">${row.math}</td>
                    <td class="px-3 py-2 ${hl('reading')}">${row.reading}</td>
                    <td class="px-3 py-2 ${hl('writing')}">${row.writing}</td>
                    <td class="px-3 py-2 ${hl('final_score')}">${row.final_score}</td>
                </tr>
            `).join('');
        } catch (err) {
            errBox.textContent = 'Gagal menghubungi server pengujian.';
            errBox.classList.remove('hidden');
        } finally {
            btn.disabled = false;
            btn.textContent = 'Jalankan Pengujian';
        }
    }
</script>
@endpush
