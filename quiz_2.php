<?php
declare(strict_types=1);

/**
 * Quiz 2: Balanced brackets validator for (), {}, []
 * Usage (CLI):
 *   php quiz_2.php "([)]"   # prints true/false
 */

function isBalanced(string $s): bool
{
    $len = strlen($s);
    if (($len & 1) === 1) {
        return false; // odd length cannot be fully paired
    }
    $stack = [];
    for ($i = 0; $i < $len; $i++) {
        switch ($s[$i]) {
            case '(':
            case '[':
            case '{':
                $stack[] = $s[$i];
                break;
            case ')':
                if (empty($stack) || array_pop($stack) !== '(') return false;
                break;
            case ']':
                if (empty($stack) || array_pop($stack) !== '[') return false;
                break;
            case '}':
                if (empty($stack) || array_pop($stack) !== '{') return false;
                break;
            default:
                // ignore any other characters if present
        }
    }
    return empty($stack);
}

if (PHP_SAPI === 'cli' && isset($argv) && basename($argv[0]) === 'quiz_2.php') {
    $input = $argv[1] ?? '';
    echo isBalanced($input) ? 'true' . PHP_EOL : 'false' . PHP_EOL;
}


