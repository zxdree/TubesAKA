<?php

namespace App\Http\Controllers;

class QuickSortIterativeController extends Controller
{
    // metode untuk mengukur waktu eksekusi Quick Sort Iteratif
    public function measure(array $dataset, string $sortBy, string $order): array
    {
        return $this->measureWith($dataset, function (array &$data, int $low, int $high) use ($sortBy, $order): void {
            $this->sortIterative($data, $low, $high, $sortBy, $order);
        });
    }

    // metode untuk mengurutkan array menggunakan Quick Sort Iteratif
    public function sortIterative(array &$arr, int $low, int $high, string $sortBy, string $order): void
    {
        if ($low >= $high) {
            return;
        }

        $stack = [[$low, $high]];

        while (! empty($stack)) {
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
