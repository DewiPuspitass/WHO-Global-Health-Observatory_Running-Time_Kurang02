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

        foreach ($methods as $m) {
            $start = hrtime(true);
            $results[$m] = $m === 'iterative'
                ? $this->mergeSortIterative($rows, $order, $sortBy)
                : $this->mergeSort($rows, $order, $sortBy);
            $timings[$m] = round((hrtime(true) - $start) / 1e6, 4);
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
        for ($i = 1, $n = count($rows); $i < $n; $i++) {
            $cmp = $this->compareValues($rows[$i - 1][$sortBy] ?? '', $rows[$i][$sortBy] ?? '', $sortBy);

            if ($order === 'asc' ? $cmp > 0 : $cmp < 0) {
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

        for ($width = 1; $width < $n; $width *= 2) {
            $result = [];

            for ($i = 0; $i < $n; $i += 2 * $width) {
                $left  = array_slice($data, $i, $width);
                $right = array_slice($data, $i + $width, $width);

                $result = array_merge($result, $this->merge($left, $right, $order, $sortBy));
            }

            $data = $result;
        }

        return $data;
    }

    /* Penggabungan (Merge) dua sub-array terurut. */
    private function merge(array $left, array $right, string $order, string $sortBy): array
    {
        $result = [];
        $i = $j = 0;
        $nl = count($left);
        $nr = count($right);

        while ($i < $nl && $j < $nr) {
            $cmp = $this->compareValues($left[$i][$sortBy] ?? '', $right[$j][$sortBy] ?? '', $sortBy);
            $takeLeft = $order === 'asc' ? $cmp <= 0 : $cmp >= 0;

            if ($takeLeft) {
                $result[] = $left[$i++];
            } else {
                $result[] = $right[$j++];
            }
        }

        while ($i < $nl) {
            $result[] = $left[$i++];
        }

        while ($j < $nr) {
            $result[] = $right[$j++];
        }

        return $result;
    }

    /* Perbandingan nilai untuk Age dan Medical Condition. */
    private function compareValues(mixed $a, mixed $b, string $sortBy): int
    {
        if ($sortBy === 'Age') {
            return (int) $a <=> (int) $b;
        }

        return strcasecmp((string) $a, (string) $b);
    }
}