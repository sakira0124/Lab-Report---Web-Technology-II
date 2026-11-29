<?php
// Q8: same number of characters?
function sameLength(string $a, string $b): bool {
    return strlen($a) === strlen($b);
}
var_dump(sameLength("hello", "world"));  // true
echo "<br>";
var_dump(sameLength("php", "mysql"));    // false
