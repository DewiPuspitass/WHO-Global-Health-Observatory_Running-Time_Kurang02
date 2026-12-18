<?php

namespace App\Http\Controllers;

use App\Traits\MergeSortTrait;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    use MergeSortTrait;

    private const MAX_CSV_LIMIT = 50000;
    private const PREVIEW_LIMIT = 500;

    public function index(Request $request)
    {
        $order = in_array($request->query('order'), ['asc', 'desc'], true) ? $request->query('order') : 'asc';
        $method = in_array($request->query('method'), ['recursive', 'iterative', 'both'], true) ? $request->query('method') : 'both';
        $sortBy = in_array($request->query('sort_by'), ['Age', 'Medical Condition'], true) ? $request->query('sort_by') : 'Age';
        $inputSize = max(1, min(self::MAX_CSV_LIMIT, (int) $request->query('size', 100)));
        $isRun = $request->boolean('run');

        $startTime = hrtime(true);
        $rawRows = $this->readCsv($inputSize);
        $readTimeMs = $this->elapsedMs($startTime);
        $actualSize = count($rawRows);

        if (!$isRun) {
            return view('dashboard.index', [
                'rows' => array_slice($rawRows, 0, self::PREVIEW_LIMIT),
                'isRun' => false,
                'order' => $order,
                'method' => $method,
                'sortBy' => $sortBy,
                'inputSize' => $actualSize,
                'readTimeMs' => $readTimeMs,
                'timings' => null,
                'isSorted' => false,
                'sameResult' => null,
            ]);
        }

        $run = $this->sortRows($rawRows, $order, $method, $sortBy);

        return view('dashboard.index', [
            'rows' => array_slice($run['sorted'], 0, self::PREVIEW_LIMIT),
            'isRun' => true,
            'order' => $order,
            'method' => $method,
            'sortBy' => $sortBy,
            'inputSize' => $actualSize,
            'readTimeMs' => $readTimeMs,
            'timings' => $run['timings'],
            'isSorted' => $run['isSorted'],
            'sameResult' => $run['sameResult'],
        ]);
    }

    public function analysis(Request $request)
    {
        $order = in_array($request->query('order'), ['asc', 'desc'], true) ? $request->query('order') : 'asc';
        $method = in_array($request->query('method'), ['recursive', 'iterative', 'both'], true) ? $request->query('method') : 'both';
        $sortBy = in_array($request->query('sort_by'), ['Age', 'Medical Condition'], true) ? $request->query('sort_by') : 'Age';
        $scenario = in_array($request->query('scenario'), ['average', 'best', 'worst'], true) ? $request->query('scenario') : 'average';

        $rawSizes = $request->query('sizes', '10,50,100,500,1000,2500,5000');
        $testSizes = $this->parseInputSizes($rawSizes);
        $maxNeeded = max($testSizes);

        $startTime = hrtime(true);
        $rows = $this->readCsv($maxNeeded);
        $readTimeMs = $this->elapsedMs($startTime);
        $totalAvailable = count($rows);

        $benchmark = [];
        foreach ($testSizes as $size) {
            if ($size > $totalAvailable) {
                continue;
            }

            $subset = array_slice($rows, 0, $size);

            if ($scenario === 'best') {
                usort($subset, function ($firstRow, $secondRow) use ($sortBy, $order) {
                    $comparison = $this->compareValues($firstRow[$sortBy] ?? '', $secondRow[$sortBy] ?? '', $sortBy);
                    return $order === 'asc' ? $comparison : -$comparison;
                });
            } elseif ($scenario === 'worst') {
                usort($subset, function ($firstRow, $secondRow) use ($sortBy, $order) {
                    $comparison = $this->compareValues($firstRow[$sortBy] ?? '', $secondRow[$sortBy] ?? '', $sortBy);
                    return $order === 'asc' ? -$comparison : $comparison;
                });
            }

            $recursiveStart = hrtime(true);
            $recursiveResult = $this->mergeSort($subset, $order, $sortBy);
            $recursiveTimeMs = round($this->elapsedMs($recursiveStart), 4);

            $iterativeStart = hrtime(true);
            $iterativeResult = $this->mergeSortIterative($subset, $order, $sortBy);
            $iterativeTimeMs = round($this->elapsedMs($iterativeStart), 4);

            $benchmark[] = [
                'size' => $size,
                'recursive' => $recursiveTimeMs,
                'iterative' => $iterativeTimeMs,
                'diff' => round(abs($recursiveTimeMs - $iterativeTimeMs), 4),
                'faster' => $iterativeTimeMs < $recursiveTimeMs ? 'Iteratif' : ($recursiveTimeMs < $iterativeTimeMs ? 'Rekursif' : 'Setara'),
                'sameResult' => array_column($recursiveResult, $sortBy) === array_column($iterativeResult, $sortBy),
            ];
        }

        $chartData = [
            'sizes' => array_column($benchmark, 'size'),
            'recursive' => array_column($benchmark, 'recursive'),
            'iterative' => array_column($benchmark, 'iterative'),
        ];

        return view('dashboard.analysis', [
            'order' => $order,
            'method' => $method,
            'sortBy' => $sortBy,
            'scenario' => $scenario,
            'rawSizes' => implode(',', array_column($benchmark, 'size')),
            'totalAvailable' => $totalAvailable,
            'readTimeMs' => $readTimeMs,
            'benchmark' => $benchmark,
            'chartData' => $chartData,
        ]);
    }

    private function parseInputSizes(string $rawSizesInput): array
    {
        $validSizes = array_filter(array_map('intval', explode(',', $rawSizesInput)), fn($n) => $n > 0 && $n <= self::MAX_CSV_LIMIT);
        $validSizes = array_unique($validSizes);
        sort($validSizes);

        return !empty($validSizes) ? $validSizes : [10, 100, 500, 1000, 5000];
    }

    private function readCsv(int $limit): array
    {
        $path = storage_path('app/datasets/healthcare_dataset.csv');
        $rows = [];

        if (!is_readable($path) || ($handle = fopen($path, 'r')) === false) {
            return $rows;
        }

        $header = fgetcsv($handle);
        if ($header !== false) {
            $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', $header[0]);

            while (count($rows) < $limit && ($row = fgetcsv($handle)) !== false) {
                if (count($row) === count($header)) {
                    $rows[] = array_combine($header, $row);
                }
            }
        }
        fclose($handle);

        return $rows;
    }

    private function elapsedMs(int $startTime): float
    {
        return (hrtime(true) - $startTime) / 1e6;
    }
}
