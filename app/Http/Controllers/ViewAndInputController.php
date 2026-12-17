<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ViewAndInputController extends Controller
{
    // metode untuk menghitung jumlah baris data siswa
    public function totalRows(): view
    {
        $totalRows = count($this->loadAll());

        return view('validation', compact('totalRows'));
    }
   
    //
    public function singlePage(): View
    {
        $totalRows = count($this->loadAll());

        return view('pages.single', compact('totalRows'));
    }

    /**
     * Menampilkan tampilan sederhana tanpa Three.js (Tahap 1: Uji Tunggal).
     */
    public function simpleSinglePage(): View
    {
        $totalRows = count($this->loadAll());

        return view('pages.simple.single', compact('totalRows'));
    }

    /**
     * Menampilkan tampilan sederhana tanpa Three.js (Tahap 2: Pembanding & Grafik).
     */
    public function simpleBenchmarkPage(): View
    {
        $totalRows = count($this->loadAll());

        return view('pages.simple.benchmark', compact('totalRows'));
    }

    // metode untuk menampilkan halaman benchmark
    public function benchmarkPage(): View
    {
        $totalRows = count($this->loadAll());

        return view('pages.benchmark', compact('totalRows'));
    }

    // metode untuk menampilkan halaman create
    public function createPage(): View
    {
        $allData = $this->loadAll();
        $totalRows = count($allData);
        $latestRows = array_reverse($allData);

        return view('pages.create', compact('totalRows', 'latestRows'));
    }

    // metode untuk menyimpan data siswa baru
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'gender' => 'required|in:female,male',
            'race' => 'nullable|string',
            'parent_edu' => 'nullable|string',
            'lunch' => 'nullable|string',
            'test_prep' => 'required|string',
            'math' => 'required|numeric|min:0|max:100',
            'reading' => 'required|numeric|min:0|max:100',
            'writing' => 'required|numeric|min:0|max:100',
        ]);

        $totalRows = $this->appendRow($validated);
        $finalScore = round(($validated['math'] + $validated['reading'] + $validated['writing']) / 3, 2);

        return response()->json([
            'message' => 'Data siswa berhasil ditambahkan ke StudentsPerformance.csv!',
            'total_rows' => $totalRows,
            'final_score' => $finalScore,
        ]);
    }

   // metode untuk membaca seluruh data dari file CSV
    public function loadAll(): array
    {
        $filePath = $this->csvPath();

        if (! file_exists($filePath)) {
            return [];
        }

        $rows = [];
        $handle = fopen($filePath, 'r');

        if ($handle !== false) {
            fgetcsv($handle);
            $id = 1;

            while (($data = fgetcsv($handle)) !== false) {
                if (count($data) < 8) {
                    continue;
                }

                $math = (float) $data[5];
                $reading = (float) $data[6];
                $writing = (float) $data[7];
                $finalScore = round(($math + $reading + $writing) / 3, 2);

                $rows[] = [
                    'id' => sprintf('S-%04d', $id++),
                    'gender' => $data[0],
                    'math' => $math,
                    'reading' => $reading,
                    'writing' => $writing,
                    'final_score' => $finalScore,
                ];
            }

            fclose($handle);
        }

        return $rows;
    }

    // metode untuk menyiapkan ukuran input (N) dan skenario urutan awal data
    public function prepareScenario(int $size, string $scenario, string $sortBy, string $order): array
    {
        $rawData = $this->loadAll();
        $total = count($rawData);

        if ($total === 0) {
            return [];
        }

        $dataset = [];

        for ($i = 0; $i < $size; $i++) {
            $item = $rawData[$i % $total];
            $item['id'] = sprintf('S-%04d', $i + 1);
            $dataset[] = $item;
        }

        if ($scenario === 'sorted') {
            usort($dataset, fn (array $a, array $b): int => $order === 'asc' ? ($a[$sortBy] <=> $b[$sortBy]) : ($b[$sortBy] <=> $a[$sortBy]));
        } elseif ($scenario === 'reversed') {
            usort($dataset, fn (array $a, array $b): int => $order === 'asc' ? ($b[$sortBy] <=> $a[$sortBy]) : ($a[$sortBy] <=> $b[$sortBy]));
        } elseif ($scenario === 'nearly_sorted') {
            usort($dataset, fn (array $a, array $b): int => $order === 'asc' ? ($a[$sortBy] <=> $b[$sortBy]) : ($b[$sortBy] <=> $a[$sortBy]));
            $step = max(1, intdiv($size, 10));

            for ($i = 0; $i < $size - 1; $i += $step) {
                [$dataset[$i], $dataset[$i + 1]] = [$dataset[$i + 1], $dataset[$i]];
            }
        }

        return $dataset;
    }

    // metode untuk menambahkan 1 baris data baru ke bagian akhir file CSV
    private function appendRow(array $data): int
    {
        $filePath = $this->csvPath();

        if (file_exists($filePath) && filesize($filePath) > 0) {
            $content = file_get_contents($filePath);

            if ($content !== false && substr($content, -1) !== "\n") {
                file_put_contents($filePath, "\n", FILE_APPEND);
            }
        }

        $handle = fopen($filePath, 'a');

        if ($handle !== false) {
            fputcsv($handle, [
                $data['gender'],
                $data['race'] ?? 'group B',
                $data['parent_edu'] ?? "bachelor's degree",
                $data['lunch'] ?? 'standard',
                $data['test_prep'],
                $data['math'],
                $data['reading'],
                $data['writing'],
            ]);
            fclose($handle);
        }

        return count($this->loadAll());
    }

    private function csvPath(): string
    {
        return storage_path('app/StudentsPerformance.csv');
    }
}
