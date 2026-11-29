<?php
// Q15: sum; if equal return triple the sum
function specialSum(int $a, int $b): int {
    return ($a === $b) ? 3 * ($a + $b) : $a + $b;
}
echo "1, 2 => " . specialSum(1, 2) . "<br>";
echo "3, 2 => " . specialSum(3, 2) . "<br>";
echo "2, 2 => " . specialSum(2, 2);
