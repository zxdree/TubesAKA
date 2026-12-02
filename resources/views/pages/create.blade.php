@extends('layouts.app')

@section('title', 'Input Data CSV - QuickSort Analyzer')

@section('content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-xl shadow flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Tambah Data Siswa ke File CSV</h1>
            <p class="text-sm text-slate-500 mt-1">Data baru akan langsung ditambahkan ke baris akhir <code>storage/app/StudentsPerformance.csv</code>.</p>
        </div>
        <span id="totalBadge" class="text-xs font-semibold bg-indigo-50 text-indigo-700 px-3 py-1.5 rounded-lg border border-indigo-200">
            Total Data: {{ $totalRows }} baris
        </span>
    </div>

    <!-- Form Tambah Data -->
    <div class="bg-white p-6 rounded-xl shadow space-y-4">
        <div id="alertBox" class="hidden p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium"></div>

        <form id="createForm" onsubmit="createData(event)" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-semibold mb-1">Gender</label>
                <select id="new_gender" class="w-full border rounded-lg p-2">
                    <option value="female">Female</option>
                    <option value="male">Male</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Kelompok (Race/Ethnicity)</label>
                <select id="new_race" class="w-full border rounded-lg p-2">
                    <option value="group A">Group A</option>
                    <option value="group B" selected>Group B</option>
                    <option value="group C">Group C</option>
                    <option value="group D">Group D</option>
                    <option value="group E">Group E</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Persiapan Ujian</label>
                <select id="new_prep" class="w-full border rounded-lg p-2">
                    <option value="none">None</option>
                    <option value="completed">Completed</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Nilai Math (0 - 100)</label>
                <input type="number" id="new_math" min="0" max="100" required placeholder="Contoh: 95" class="w-full border rounded-lg p-2 w-full border rounded-lg p-2 [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Nilai Reading (0 - 100)</label>
                <input type="number" id="new_reading" min="0" max="100" required placeholder="Contoh: 92" class="w-full border rounded-lg p-2 [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1">Nilai Writing (0 - 100)</label>
                <input type="number" id="new_writing" min="0" max="100" required placeholder="Contoh: 98" class="w-full border rounded-lg p-2 w-full border rounded-lg p-2 [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
            </div>

            <div class="md:col-span-3 pt-2">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 px-6 rounded-lg">
                    + Simpan Data ke CSV
                </button>
            </div>
        </form>
    </div>

    <!-- Tabel Seluruh Data CSV dengan Slider (10 Baris per Tampilan) -->
   <!-- Tabel Seluruh Data CSV dengan Scrollbar Samping (Tinggi 10 Baris) -->
    <div class="bg-white p-6 rounded-xl shadow space-y-3">
        <div>
            <h2 class="text-lg font-bold">Daftar Seluruh Data CSV (Terbaru di Atas)</h2>
            <p class="text-xs text-slate-500">Total keseluruhan: <span class="font-semibold text-slate-700">{{ $totalRows }} data</span> (geser scrollbar di samping untuk melihat seluruh data)</p>
        </div>

        <!-- Kontainer dibatasi max-h-[440px] (pas 10 baris + header) dengan overflow-y-auto untuk scrollbar samping -->
        <div class="overflow-x-auto overflow-y-auto max-h-[440px] border rounded-lg">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-100 sticky top-0 z-10 shadow-sm">
                    <tr>
                        <th class="p-2.5">No</th>
                        <th class="p-2.5">ID</th>
                        <th class="p-2.5">Gender</th>
                        <th class="p-2.5">Math</th>
                        <th class="p-2.5">Reading</th>
                        <th class="p-2.5">Writing</th>
                        <th class="p-2.5">Nilai Akhir</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($latestRows as $index => $row)
                    <tr class="hover:bg-slate-50">
                        <td class="p-2.5 text-slate-400">{{ $index + 1 }}</td>
                        <td class="p-2.5 font-medium">{{ $row['id'] }}</td>
                        <td class="p-2.5">{{ $row['gender'] }}</td>
                        <td class="p-2.5">{{ $row['math'] }}</td>
                        <td class="p-2.5">{{ $row['reading'] }}</td>
                        <td class="p-2.5">{{ $row['writing'] }}</td>
                        <td class="p-2.5 font-bold text-indigo-700">{{ $row['final_score'] }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="p-4 text-center text-slate-400">Belum ada data di file CSV.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    async function createData(event) {
        event.preventDefault();
        const payload = {
            gender: document.getElementById('new_gender').value,
            race: document.getElementById('new_race').value,
            parent_edu: "bachelor's degree",
            lunch: 'standard',
            test_prep: document.getElementById('new_prep').value,
            math: document.getElementById('new_math').value,
            reading: document.getElementById('new_reading').value,
            writing: document.getElementById('new_writing').value,
        };

        const res = await fetch("{{ route('students.csv.store') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify(payload)
        });

        const data = await res.json();
        if (res.ok) {
            const alertBox = document.getElementById('alertBox');
            alertBox.innerText = `${data.message} Nilai Akhir: ${data.final_score}. Halaman akan dimuat ulang...`;
            alertBox.classList.remove('hidden');
            setTimeout(() => location.reload(), 1000);
        } else {
            alert('Gagal menyimpan: ' + (data.message || 'Periksa kembali inputan'));
        }
    }
</script>
@endpush