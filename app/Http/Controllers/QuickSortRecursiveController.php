<?php

namespace App\Http\Controllers;

class QuickSortRecursiveController extends Controller
{
    // metode untuk mengukur waktu eksekusi Quick Sort Rekursif
    public function measure(array $dataset, string $sortBy, string $order): array
    {
        return $this->measureWith($dataset, function (array &$data, int $low, int $high) use ($sortBy, $order): void {
            $this->sortRecursive($data, $low, $high, $sortBy, $order);
        });
    }

    // metode untuk mengurutkan array menggunakan Quick Sort Rekursif
    public function sortRecursive(array &$arr, int $low, int $high, string $sortBy, string $order): void
    {
        if ($low < $high) {
            $pi = $this->partition($arr, $low, $high, $sortBy, $order);
            $this->sortRecursive($arr, $low, $pi - 1, $sortBy, $order);
            $this->sortRecursive($arr, $pi + 1, $high, $sortBy, $order);
        }
    }
}
