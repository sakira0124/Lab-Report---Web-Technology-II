<?php
// Q30: marks of 10 students
$marks = [78, 65, 90, 45, 88, 72, 56, 95, 61, 83];
echo "Marks: " . implode(", ", $marks) . "<br>";
echo "Number of students: " . count($marks) . "<br>";
echo "Total: " . array_sum($marks) . "<br>";
echo "Average: " . round(array_sum($marks) / count($marks), 2) . "<br>";
echo "Highest: " . max($marks) . "<br>";
echo "Lowest: " . min($marks) . "<br>";
$a = $marks; sort($a);  echo "Ascending: " . implode(", ", $a) . "<br>";
$d = $marks; rsort($d); echo "Descending: " . implode(", ", $d);
