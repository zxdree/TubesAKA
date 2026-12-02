<?php

namespace App\Services;

class QuickSortService
{
    /**
     * Mengukur waktu eksekusi (dalam ms) dan mengembalikan data terurut
     */
    public function measure(string $type, array $dataset, string $sortBy, string $order): array
    {
        $dataCopy = $dataset;
        $start = hrtime(true);

        if (count($dataCopy) > 0) {
            if ($type === 'iterative') {
                $this->sortIterative($dataCopy, 0, count($dataCopy) - 1, $sortBy, $order);
            } else {
                $this->sortRecursive($dataCopy, 0, count($dataCopy) - 1, $sortBy, $order);
            }
        }

        $elapsedMs = round((hrtime(true) - $start) / 1e6, 4);

        return [
            'time_ms' => $elapsedMs,
            'sorted_data' => $dataCopy,
        ];
    }

    private function partition(array &$arr, int $low, int $high, string $sortBy, string $order): int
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

    public function sortRecursive(array &$arr, int $low, int $high, string $sortBy, string $order): void
    {
        if ($low < $high) {
            $pi = $this->partition($arr, $low, $high, $sortBy, $order);
            $this->sortRecursive($arr, $low, $pi - 1, $sortBy, $order);
            $this->sortRecursive($arr, $pi + 1, $high, $sortBy, $order);
        }
    }

    public function sortIterative(array &$arr, int $low, int $high, string $sortBy, string $order): void
    {
        if ($low >= $high) return;

        // Stack eksplisit menggunakan array PHP
        $stack = [[$low, $high]];

        while (!empty($stack)) {
            [$l, $h] = array_pop($stack);
            if ($l < $h) {
                $pi = $this->partition($arr, $l, $h, $sortBy, $order);
                if ($pi - 1 > $l) {
                    $stack[] = [$l, $pi - 1];
                }
                if ($pi + 1 < $h) {
                    $stack[] = [$pi + 1, $h];
                }
            }
        }
    }
}