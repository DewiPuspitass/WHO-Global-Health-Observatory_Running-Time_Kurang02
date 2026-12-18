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

        $start = hrtime(true);
        $rawRows = $this->readCsv($inputSize);
        $readTimeMs = $this->elapsedMs($start);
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

        $start = hrtime(true);
        $rows = $this->readCsv($maxNeeded);
        $readTimeMs = $this->elapsedMs($start);
        $totalAvailable = count($rows);

        $benchmark = [];
        foreach ($testSizes as $size) {
            if ($size > $totalAvailable) {
                continue;
            }

            $subset = array_slice($rows, 0, $size);

            if ($scenario === 'best') {
                usort($subset, function ($a, $b) use ($sortBy, $order) {
                    $cmp = $this->compareValues($a[$sortBy] ?? '', $b[$sortBy] ?? '', $sortBy);
                    return $order === 'asc' ? $cmp : -$cmp;
                });
            } elseif ($scenario === 'worst') {
                usort($subset, function ($a, $b) use ($sortBy, $order) {
                    $cmp = $this->compareValues($a[$sortBy] ?? '', $b[$sortBy] ?? '', $sortBy);
                    return $order === 'asc' ? -$cmp : $cmp;
                });
            }

            $tRec = hrtime(true);
            $resRec = $this->mergeSort($subset, $order, $sortBy);
            $timeRec = round($this->elapsedMs($tRec), 4);

            $tIter = hrtime(true);
            $resIter = $this->mergeSortIterative($subset, $order, $sortBy);
            $timeIter = round($this->elapsedMs($tIter), 4);

            $benchmark[] = [
                'size' => $size,
                'recursive' => $timeRec,
                'iterative' => $timeIter,
                'diff' => round(abs($timeRec - $timeIter), 4),
                'faster' => $timeIter < $timeRec ? 'Iteratif' : ($timeRec < $timeIter ? 'Rekursif' : 'Setara'),
                'sameResult' => array_column($resRec, $sortBy) === array_column($resIter, $sortBy),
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

    private function parseInputSizes(string $raw): array
    {
        $parts = array_filter(array_map('intval', explode(',', $raw)), fn($n) => $n > 0 && $n <= self::MAX_CSV_LIMIT);
        $parts = array_unique($parts);
        sort($parts);

        return !empty($parts) ? $parts : [10, 100, 500, 1000, 5000];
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

    private function elapsedMs(int $start): float
    {
        return (hrtime(true) - $start) / 1e6;
    }
}
