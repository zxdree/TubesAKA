@extends('layouts.app')

@section('title', 'Input Data CSV — QuickSort Analyzer')
@section('page_id', 'create')

@section('content')
    <!-- HERO TELEMETRY PANE -->
    <section class="rk-glass rounded-[1.4rem] p-6 md:p-7 rk-rise">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-5">
            <div class="space-y-3">
                <p class="rk-eyebrow m-0">
                    <span class="rk-dot rk-dot-lime"></span>
                    Modul 03 &middot; Manajemen Dataset
                </p>
                <h1 class="rk-display text-5xl sm:text-6xl m-0">
                    INPUT DATA SISWA <em class="rk-accent">KE FILE CSV</em>
                </h1>
                <p class="text-base text-[var(--color-text-muted)] m-0 leading-relaxed max-w-2xl">
                    Tambahkan entri siswa baru langsung ke baris akhir <code>storage/app/StudentsPerformance.csv</code>.
                    Setiap entri baru memicu gelombang node pada grafik batang 3D di samping kanan.
                </p>
            </div>

            <div id="totalBadge" class="rk-chip shrink-0">
                <span class="rk-dot rk-dot-aqua"></span>
                <span>Total:</span>
                <strong id="totalRowsText" class="text-[var(--color-accent)]">{{ number_format($totalRows) }} baris</strong>
            </div>
        </div>
    </section>

    <!-- FORM TAMBAH DATA -->
    <section class="rk-glass rounded-[1.4rem] p-6 space-y-5 rk-rise rk-rise-d1">
        <div class="rk-eyebrow">
            <span class="rk-dot rk-dot-aqua"></span>
            Formulir Entri Mahasiswa / Siswa
        </div>

        <div id="alertBox" class="hidden rk-alert rk-alert-success" role="status"></div>
        <div id="errorBox" class="hidden rk-alert rk-alert-error" role="alert"></div>

        <form id="createForm" onsubmit="createData(event)" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
            <div>
                <label for="new_gender" class="rk-label">Gender</label>
                <select id="new_gender" class="rk-select">
                    <option value="female">Female</option>
                    <option value="male">Male</option>
                </select>
            </div>

            <div>
                <label for="new_race" class="rk-label">GROUP</label>
                <select id="new_race" class="rk-select">
                    <option value="group A">Group A</option>
                    <option value="group B" selected>Group B</option>
                    <option value="group C">Group C</option>
                    <option value="group D">Group D</option>
                    <option value="group E">Group E</option>
                </select>
            </div>

            <div>
                <label for="new_prep" class="rk-label">Persiapan Ujian</label>
                <select id="new_prep" class="rk-select">
                    <option value="none">None</option>
                    <option value="completed">Completed</option>
                </select>
            </div>

            <div>
                <label for="new_math" class="rk-label">Nilai Math (0 – 100)</label>
                <input type="number" id="new_math" min="0" max="100" required placeholder="Contoh: 95" class="rk-input">
            </div>

            <div>
                <label for="new_reading" class="rk-label">Nilai Reading (0 – 100)</label>
                <input type="number" id="new_reading" min="0" max="100" required placeholder="Contoh: 92" class="rk-input">
            </div>

            <div>
                <label for="new_writing" class="rk-label">Nilai Writing (0 – 100)</label>
                <input type="number" id="new_writing" min="0" max="100" required placeholder="Contoh: 98" class="rk-input">
            </div>

            <div class="sm:col-span-2 xl:col-span-3 pt-2 flex flex-wrap items-center justify-between gap-3">
                <button type="submit" id="btnSaveCsv" class="rk-lamp">
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                    <span>Simpan Data ke CSV</span>
                </button>
                <span class="text-sm text-[var(--color-text-muted)]">
                    Nilai Akhir dihitung otomatis sebagai rata-rata (Math + Reading + Writing) / 3.
                </span>
            </div>
        </form>
    </section>

    <!-- TABEL DATA CSV -->
    <section class="rk-glass rounded-[1.4rem] p-6 space-y-4 rk-rise rk-rise-d2">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="rk-display text-3xl m-0">DAFTAR SELURUH DATA CSV (TERBARU DI ATAS)</h2>
                <p class="text-sm text-[var(--color-text-muted)] m-0 mt-1">
                    Total keseluruhan: <strong id="tableTotalCount" class="text-[var(--color-text-body)]">{{ $totalRows }}</strong> data
                </p>
            </div>
        </div>

        <div class="rk-table-wrap max-h-[440px]">
            <table class="rk-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID</th>
                        <th>Gender</th>
                        <th>Math</th>
                        <th>Reading</th>
                        <th>Writing</th>
                        <th>Nilai Akhir</th>
                    </tr>
                </thead>
                <tbody id="csvTableBody">
                    @forelse($latestRows as $index => $row)
                    <tr>
                        <td class="text-[var(--color-text-muted)]">{{ $index + 1 }}</td>
                        <td class="font-semibold">{{ $row['id'] }}</td>
                        <td>{{ $row['gender'] }}</td>
                        <td>{{ $row['math'] }}</td>
                        <td>{{ $row['reading'] }}</td>
                        <td>{{ $row['writing'] }}</td>
                        <td class="font-bold text-[var(--color-accent)]">{{ $row['final_score'] }}</td>
                    </tr>
                    @empty
                    <tr id="emptyCsvRow">
                        <td colspan="7" class="p-6 text-center text-[var(--color-text-muted)]">Belum ada data di file CSV.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    async function createData(event) {
        event.preventDefault();

        const btn = document.getElementById('btnSaveCsv');
        const alertBox = document.getElementById('alertBox');
        const errorBox = document.getElementById('errorBox');

        alertBox.classList.add('hidden');
        errorBox.classList.add('hidden');
        btn.disabled = true;
        btn.querySelector('span').textContent = 'Menyimpan...';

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

        try {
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
                alertBox.textContent = `${data.message} Nilai Akhir: ${data.final_score}. Total baris kini: ${data.total_rows}.`;
                alertBox.classList.remove('hidden');

                document.getElementById('totalRowsText').textContent = `${Number(data.total_rows).toLocaleString()} baris`;
                document.getElementById('tableTotalCount').textContent = data.total_rows;

                const emptyRow = document.getElementById('emptyCsvRow');
                if (emptyRow) emptyRow.remove();

                const tbody = document.getElementById('csvTableBody');
                const newRow = document.createElement('tr');
                newRow.className = 'rk-col-highlight';
                newRow.innerHTML = `
                    <td class="text-[var(--color-text-muted)]">NEW</td>
                    <td class="font-semibold">S-${String(data.total_rows).padStart(4, '0')}</td>
                    <td>${payload.gender}</td>
                    <td>${payload.math}</td>
                    <td>${payload.reading}</td>
                    <td>${payload.writing}</td>
                    <td class="font-bold text-[var(--color-accent)]">${data.final_score}</td>
                `;
                tbody.prepend(newRow);

                window.QuickSortStage?.pulseNewStudentNode(data.final_score);
                window.rkPlayTone?.(720, 0.08, 'sine', 0.045);

                document.getElementById('new_math').value = '';
                document.getElementById('new_reading').value = '';
                document.getElementById('new_writing').value = '';
            } else {
                errorBox.textContent = 'Gagal menyimpan: ' + (data.message || 'Periksa kembali inputan.');
                errorBox.classList.remove('hidden');
                window.rkPlayTone?.(220, 0.09, 'sawtooth', 0.03);
            }
        } catch (err) {
            errorBox.textContent = 'Gagal terhubung ke server saat menyimpan data CSV.';
            errorBox.classList.remove('hidden');
        } finally {
            btn.disabled = false;
            btn.querySelector('span').textContent = 'Simpan Data ke CSV';
        }
    }
</script>
@endpush
