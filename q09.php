<?php
// Q9: divisible by 5?
function divisibleBy5(int $n): bool {
    return $n % 5 === 0;
}
foreach ([10, 23, 0, 75] as $n) {
    echo "$n => " . (divisibleBy5($n) ? "true" : "false") . "<br>";
}
