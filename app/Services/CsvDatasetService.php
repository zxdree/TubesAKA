<?php

namespace App\Services;

class CsvDatasetService
{
    private string $filePath;

    public function __construct()
    {
        $this->filePath = storage_path('app/StudentsPerformance.csv');
    }

    /**
     * Membaca seluruh data dari file CSV dan menghitung nilai akhir
     */
    public function loadAll(): array
    {
        if (!file_exists($this->filePath)) {
            return [];
        }

        $rows = [];
        if (($handle = fopen($this->filePath, 'r')) !== false) {
            fgetcsv($handle); // Lewati baris header
            $id = 1;

            while (($data = fgetcsv($handle)) !== false) {
                if (count($data) < 8) continue;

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

    /**
     * Menambahkan 1 baris data baru ke bagian akhir file CSV
     */
    public function appendRow(array $data): int
    {
        if (file_exists($this->filePath) && filesize($this->filePath) > 0) {
            $content = file_get_contents($this->filePath);
            if (substr($content, -1) !== "\n") {
                file_put_contents($this->filePath, "\n", FILE_APPEND);
            }
        }

        if (($handle = fopen($this->filePath, 'a')) !== false) {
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

    /**
     * Menyiapkan ukuran input (N) dan skenario urutan awal data
     */
    public function prepareScenario(int $size, string $scenario, string $sortBy, string $order): array
    {
        $rawData = $this->loadAll();
        $total = count($rawData);
        if ($total === 0) return [];

        $dataset = [];
        for ($i = 0; $i < $size; $i++) {
            $item = $rawData[$i % $total];
            $item['id'] = sprintf('S-%04d', $i + 1);
            $dataset[] = $item;
        }

        if ($scenario === 'sorted') {
            usort($dataset, fn($a, $b) => $order === 'asc' ? ($a[$sortBy] <=> $b[$sortBy]) : ($b[$sortBy] <=> $a[$sortBy]));
        } elseif ($scenario === 'reversed') {
            usort($dataset, fn($a, $b) => $order === 'asc' ? ($b[$sortBy] <=> $a[$sortBy]) : ($a[$sortBy] <=> $b[$sortBy]));
        } elseif ($scenario === 'nearly_sorted') {
            usort($dataset, fn($a, $b) => $order === 'asc' ? ($a[$sortBy] <=> $b[$sortBy]) : ($b[$sortBy] <=> $a[$sortBy]));
            $step = max(1, intdiv($size, 10));
            for ($i = 0; $i < $size - 1; $i += $step) {
                [$dataset[$i], $dataset[$i + 1]] = [$dataset[$i + 1], $dataset[$i]];
            }
        }

        return $dataset;
    }
}