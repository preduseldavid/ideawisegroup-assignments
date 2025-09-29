<?php
declare(strict_types=1);

/**
 * Quiz 1: Given a collection of numbers that may contain duplicates,
 * return all possible unique permutations in any order.
 * Usage (CLI):
 *   php quiz_1.php "1,1,2"    # prints permutations as JSON lines
 */

function permuteUnique(array $nums): array
{
    // Frequency-map backtracking (no duplicate checks on each level)
    $counts = [];
    foreach ($nums as $v) {
        $counts[$v] = ($counts[$v] ?? 0) + 1; // int keys by value
    }
    $keys = array_keys($counts);
    sort($keys, SORT_NUMERIC); // deterministic order

    $targetLen = count($nums);
    $result = [];
    $path = [];

    $backtrack = function () use (&$backtrack, &$result, &$counts, &$path, $keys, $targetLen): void {
        if (count($path) === $targetLen) {
            $result[] = $path;
            return;
        }
        foreach ($keys as $val) {
            if (($counts[$val] ?? 0) === 0) {
                continue;
            }
            $counts[$val]--;
            $path[] = (int) $val;
            $backtrack();
            array_pop($path);
            $counts[$val]++;
        }
    };

    $backtrack();
    return $result;
}

if (PHP_SAPI === 'cli' && isset($argv) && basename($argv[0]) === 'quiz_1.php') {
    $input = $argv[1] ?? '';
    $nums = $input === '' ? [] : array_map('intval', array_map('trim', explode(',', $input)));
    $perms = permuteUnique($nums);
    foreach ($perms as $p) {
        echo json_encode($p, JSON_UNESCAPED_SLASHES) . PHP_EOL;
    }
}


