<?php
// Q10: recursive string length
function strLength(string $s): int {
    if ($s === '') return 0;                 // base case
    return 1 + strLength(substr($s, 1));     // recursive case
}
echo "Length of 'Nepal' = " . strLength("Nepal") . "<br>";
echo "Length of '' = " . strLength("");
