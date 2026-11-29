<?php
// Q12: index of a string in an array
function findIndex(array $arr, string $search) {
    $i = array_search($search, $arr, true);
    return $i === false ? "Not found" : $i;
}
$fruits = ["apple", "banana", "mango", "orange"];
echo "mango => " . findIndex($fruits, "mango") . "<br>";
echo "grape => " . findIndex($fruits, "grape");
