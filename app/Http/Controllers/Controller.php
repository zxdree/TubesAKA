<?php

namespace App\Http\Controllers;

abstract class Controller
{
    /**
     * Menjalankan fungsi pengurutan dan mengukur waktu eksekusi dalam milidetik.
     *
     * @param  array<int, array<string, mixed>>  $dataset
     * @param  callable(array<int, array<string, mixed>>&, int, int): void  $sorter
     * @return array{time_ms: float, sorted_data: array<int, array<string, mixed>>}
     */
    protected function measureWith(array $dataset, callable $sorter): array
    {
        $dataCopy = $dataset;
        $start = hrtime(true);

        if (count($dataCopy) > 0) {
            $sorter($dataCopy, 0, count($dataCopy) - 1);
        }

        $elapsedMs = round((hrtime(true) - $start) / 1e6, 4);

        return [
            'time_ms' => $elapsedMs,
            'sorted_data' => $dataCopy,
        ];
    }

    /**
     * Partisi Lomuto untuk Quick Sort pada kolom dan arah urutan tertentu.
     *
     * @param  array<int, array<string, mixed>>  $arr
     */
    protected function partition(array &$arr, int $low, int $high, string $sortBy, string $order): int
    {
        $pivot = $arr[$high][$sortBy];
        $i = $low - 1;

        for ($j = $low; $j < $high; $j++) {
            $condition = ($order === 'asc')
                ? ($arr[$j][$sortBy] <= $pivot)
                : ($arr[$j][$sortBy] >= $pivot);

            if ($condition) {
                $i++;
                [$arr[$i], $arr[$j]] = [$arr[$j], $arr[$i]];
            }
        }

        [$arr[$i + 1], $arr[$high]] = [$arr[$high], $arr[$i + 1]];

        return $i + 1;
    }
}
