<?php

namespace App\Traits;

trait MergeSortTrait
{
    /* Menjalankan sorting sesuai metode & kolom, lalu menghitung durasi eksekusi. */
    protected function sortRows(array $rows, string $order, string $method, string $sortBy = 'Age'): array
    {
        $methods = $method === 'both' ? ['recursive', 'iterative'] : [$method];
        $results = [];
        $timings = [];

        foreach ($methods as $currentMethod) {
            $start = hrtime(true);
            $results[$currentMethod] = $currentMethod === 'iterative'
                ? $this->mergeSortIterative($rows, $order, $sortBy)
                : $this->mergeSort($rows, $order, $sortBy);
            $timings[$currentMethod] = round((hrtime(true) - $start) / 1e6, 4);
        }

        $sorted = reset($results);

        return [
            'sorted' => $sorted,
            'timings' => $timings,
            'isSorted' => $this->isSorted($sorted, $order, $sortBy),
            'sameResult' => count($results) === 2
                ? array_column($results['recursive'], $sortBy) === array_column($results['iterative'], $sortBy)
                : null,
        ];
    }

    /* Validasi kolom acuan sudah terurut ato blom.*/
    protected function isSorted(array $rows, string $order, string $sortBy = 'Age'): bool
    {
        for ($i = 1, $totalRows = count($rows); $i < $totalRows; $i++) {
            $comparison = $this->compareValues($rows[$i - 1][$sortBy] ?? '', $rows[$i][$sortBy] ?? '', $sortBy);

            if ($order === 'asc' ? $comparison > 0 : $comparison < 0) {
                return false;
            }
        }

        return true;
    }

    /* Merge Sort Rekursif Top-Down */
    protected function mergeSort(array $data, string $order, string $sortBy = 'Age'): array
    {
        $n = count($data);
        if ($n <= 1) {
            return $data;
        }

        $mid = intdiv($n, 2);
        $left = $this->mergeSort(array_slice($data, 0, $mid), $order, $sortBy);
        $right = $this->mergeSort(array_slice($data, $mid), $order, $sortBy);

        return $this->merge($left, $right, $order, $sortBy);
    }

    /* Merge Sort Iteratif Bottom-Up */
    protected function mergeSortIterative(array $data, string $order, string $sortBy = 'Age'): array
    {
        $n = count($data);
        if ($n <= 1) {
            return $data;
        }

        for ($blockSize = 1; $blockSize < $n; $blockSize *= 2) {
            $result = [];

            for ($i = 0; $i < $n; $i += 2 * $blockSize) {
                $left  = array_slice($data, $i, $blockSize);
                $right = array_slice($data, $i + $blockSize, $blockSize);

                $result = array_merge($result, $this->merge($left, $right, $order, $sortBy));
            }

            $data = $result;
        }

        return $data;
    }

    /* Penggabungan (Merge) dua sub-array terurut. */
    private function merge(array $left, array $right, string $order, string $sortBy): array
    {
        $merged = [];
        $leftIndex = 0;
        $rightIndex = 0;
        $leftCount = count($left);
        $rightCount = count($right);

        while ($leftIndex < $leftCount && $rightIndex < $rightCount) {
            $comparison = $this->compareValues(
                $left[$leftIndex][$sortBy] ?? '',
                $right[$rightIndex][$sortBy] ?? '',
                $sortBy
            );
            $takeLeft = $order === 'asc' ? $comparison <= 0 : $comparison >= 0;

            if ($takeLeft) {
                $merged[] = $left[$leftIndex++];
            } else {
                $merged[] = $right[$rightIndex++];
            }
        }

        while ($leftIndex < $leftCount) {
            $merged[] = $left[$leftIndex++];
        }

        while ($rightIndex < $rightCount) {
            $merged[] = $right[$rightIndex++];
        }

        return $merged;
    }
    /* Perbandingan nilai untuk Age dan Medical Condition. */
    private function compareValues(mixed $leftValue, mixed $rightValue, string $sortBy): int
    {
        if ($sortBy === 'Age') {
            return (int) $leftValue <=> (int) $rightValue;
        }

        return strcasecmp((string) $leftValue, (string) $rightValue);
    }


}