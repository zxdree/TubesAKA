<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class QuickSortComparisonController extends Controller
{
    public function __construct(
        private QuickSortIterativeController $iterativeController,
        private QuickSortRecursiveController $recursiveController,
        private ViewAndInputController $viewAndInputController
    ) {}

    // method untuk menjalankan Quick SortIterativeController dan QuickSortRecursiveController dalam satu kali percobaan
    public function runSingle(Request $request): JsonResponse
    {

        $data = $this->viewAndInputController->loadAll();
        $validated = $request->validate([
            'size' => ['required', 'integer', 'min:10', 'max: ' . count($data)],
            'scenario' => ['required', Rule::in(['random', 'sorted', 'nearly_sorted', 'reversed'])],
            'sort_by' => ['required', Rule::in(['final_score', 'math', 'reading', 'writing', 'id'])],
            'order' => ['required', Rule::in(['asc', 'desc'])],
            'algo' => ['required', Rule::in(['both', 'iterative', 'recursive'])],
        ]);

        $size = (int) $validated['size'];
        $scenario = $validated['scenario'];
        $sortBy = $validated['sort_by'];
        $order = $validated['order'];
        $algo = $validated['algo'];

        $dataset = $this->viewAndInputController->prepareScenario($size, $scenario, $sortBy, $order);
        $response = [];

        if ($algo === 'both' || $algo === 'iterative') {
            $resIter = $this->iterativeController->measure($dataset, $sortBy, $order);
            $response['iterative_ms'] = $resIter['time_ms'];
            $response['sorted_sample'] = array_slice($resIter['sorted_data'], 0, 25);
        }

        if ($algo === 'both' || $algo === 'recursive') {
            if ($scenario !== 'random' && $size > 2500) {
                $response['recursive_error'] = 'Batas kedalaman rekursi PHP terlampaui (Stack Overflow risk)';
            } else {
                $resRec = $this->recursiveController->measure($dataset, $sortBy, $order);
                $response['recursive_ms'] = $resRec['time_ms'];

                if (! isset($response['sorted_sample'])) {
                    $response['sorted_sample'] = array_slice($resRec['sorted_data'], 0, 25);
                }
            }
        }

        return response()->json($response);
    }

   /// metode perbadingan rekursif dan iteratif dengan banyak data N 10 sampai 2500
    public function runBenchmark(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'scenario' => ['required', Rule::in(['random', 'sorted', 'nearly_sorted', 'reversed'])],
            'sort_by' => ['required', Rule::in(['final_score', 'math', 'reading', 'writing', 'id'])],
            'order' => ['required', Rule::in(['asc', 'desc'])],
        ]);

        $scenario = $validated['scenario'];
        $sortBy = $validated['sort_by'];
        $order = $validated['order'];

        $sizes = [10, 50, 100, 250, 500, 1000, 1500, 2000, 2500];
        $results = [];

        foreach ($sizes as $n) {
            $dataset = $this->viewAndInputController->prepareScenario($n, $scenario, $sortBy, $order);
            $resIter = $this->iterativeController->measure($dataset, $sortBy, $order);
            $timeRec = null;

            if (! ($scenario !== 'random' && $n > 2000)) {
                $resRec = $this->recursiveController->measure($dataset, $sortBy, $order);
                $timeRec = $resRec['time_ms'];
            }

            $results[] = [
                'n' => $n,
                'iterative_ms' => $resIter['time_ms'],
                'recursive_ms' => $timeRec,
            ];
        }

        return response()->json(['benchmark' => $results]);
    }
}
