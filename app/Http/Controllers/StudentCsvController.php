<?php

namespace App\Http\Controllers;

use App\Services\CsvDatasetService;
use Illuminate\Http\Request;

class StudentCsvController extends Controller
{
    public function __construct(
        private CsvDatasetService $csvService
    ) {}
    
    public function create()
    {
        $allData = $this->csvService->loadAll();
        $totalRows = count($allData);
        $latestRows = array_reverse($allData); // 10 data terbaru di paling atas

        return view('pages.create', compact('totalRows', 'latestRows'));
    }

    public function store(Request $request)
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

        $totalRows = $this->csvService->appendRow($validated);
        $finalScore = round(($validated['math'] + $validated['reading'] + $validated['writing']) / 3, 2);

        return response()->json([
            'message' => 'Data siswa berhasil ditambahkan ke StudentsPerformance.csv!',
            'total_rows' => $totalRows,
            'final_score' => $finalScore,
        ]);
    }
}