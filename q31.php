<?php
// Q31: merge, intersect, diff
function show($t, $a) { echo "<b>$t</b>: " . implode(", ", $a) . "<br>"; }
$classA = ["Ram", "Sita", "Hari", "Gita", "Rita"];
$classB = ["Hari", "Shyam", "Rita", "Anita", "Kiran"];
show("Class A", $classA);
show("Class B", $classB);
show("array_merge (all, with duplicates)", array_merge($classA, $classB));
show("array_merge + unique", array_unique(array_merge($classA, $classB)));
show("array_intersect (in both)", array_intersect($classA, $classB));
show("array_diff (only in A)", array_diff($classA, $classB));
