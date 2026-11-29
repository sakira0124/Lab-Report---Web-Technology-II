<?php
// Q13: value at given index
function valueAt(array $arr, int $index) {
    return array_key_exists($index, $arr) ? $arr[$index] : "Index out of range";
}
$nums = [10, 20, 30, 40];
echo "Index 2 => " . valueAt($nums, 2) . "<br>";
echo "Index 9 => " . valueAt($nums, 9);
