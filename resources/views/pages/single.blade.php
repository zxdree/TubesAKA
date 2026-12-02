@extends('layouts.app')

@section('title', 'Uji Tunggal - QuickSort Analyzer')

@section('content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-xl shadow flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Pengujian Tunggal & Inspeksi Hasil</h1>
            <p class="text-sm text-slate-500 mt-1">Bandingkan waktu eksekusi spesifik dan lihat urutan data mahasiswa hasil Quick Sort.</p>
        </div>
        <span style = "color: #005A9C; font-weight:bold ; border-color: #005A9C; font-size: 14px;" class="text-xs font-semibold font-blue bg-slate-100 px-3 py-5 rounded-lg border">Total Data CSV: {{ $totalRows }}</span>
    </div>

    <!-- Form Kontrol -->
    <div class="bg-white p-6 rounded-xl shadow space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div>
                <label class="block text-sm font-semibold mb-1">Algoritma</label>
                <select id="algo" class="w-full border rounded-lg p-2">
                    <option value="both">Bandingkan Keduanya</option>
                    <option value="iterative">Quick Sort Iteratif (Stack)</option>
                    <option value="recursive">Quick Sort Rekursif</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Ukuran Input (N)</label>
                <input type="number" id="size" value="{{ $totalRows }}" min="1" max="50000"
       class="w-full border rounded-lg p-2 [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Kondisi Awal Data</label>
                <select id="scenario" class="w-full border rounded-lg p-2">
                    <option value="random">Acak (Data Asli CSV)</option>
                    <option value="sorted">Sudah Terurut</option>
                    <option value="nearly_sorted">Hampir Terurut (90%)</option>
                    <option value="reversed">Terurut Terbalik</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Urutkan Berdasarkan</label>
                <select id="sort_by" class="w-full border rounded-lg p-2">
                    <option value="final_score" selected>Nilai Akhir (Rata-rata)</option>
                    <option value="math">Nilai Math</option>
                    <option value="reading">Nilai Reading</option>
                    <option value="writing">Nilai Writing</option>
                    <option value="id">ID Siswa</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Arah Urutan</label>
                <select id="order" class="w-full border rounded-lg p-2">
                    <option value="desc" selected>Terbesar ke Terkecil (DESC)</option>
                    <option value="asc">Terkecil ke Terbesar (ASC)</option>
                </select>
            </div>
        </div>

        <button onclick="runSingle()" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-6 rounded-lg">
            Jalankan Pengujian
        </button>
    </div>

    <!-- Hasil -->
    <div id="singleResult" class="hidden bg-white p-6 rounded-xl shadow space-y-4">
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
            <div class="overflow-x-auto max-h-80 border rounded-lg">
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
</div>

@endsection

@push('scripts')
<script>
    async function runSingle() {
        const sortBy = document.getElementById('sort_by').value;
        const payload = {
            algo: document.getElementById('algo').value,
            size: document.getElementById('size').value,
            scenario: document.getElementById('scenario').value,
            sort_by: sortBy,
            order: document.getElementById('order').value
        };

        const res = await fetch("{{ route('quicksort.single') }}", {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify(payload)
        });
        const data = await res.json();
        if (!res.ok) {
            alert('Input tidak valid: ' + (data.message || 'Periksa kembali parameter pengujian'));
            return;
        }

        document.getElementById('singleResult').classList.remove('hidden');
        document.getElementById('resIter').innerText = data.iterative_ms !== undefined ? `${data.iterative_ms} ms` : 'Tidak dijalankan';
        document.getElementById('resRec').innerText = data.recursive_error ? data.recursive_error : (data.recursive_ms !== undefined ? `${data.recursive_ms} ms` : 'Tidak dijalankan');

        const highlight = (col) => sortBy === col ? 'font-bold text-blue-700 bg-blue-50' : '';

        document.getElementById('previewTable').innerHTML = (data.sorted_sample || []).map(row => `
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
</script>
@endpush