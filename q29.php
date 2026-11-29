<?php
// Q29: array functions on 10 student names
function show($t, $a) { echo "<b>$t</b>: " . implode(", ", $a) . "<br>"; }
$s = ["Ram", "Sita", "Hari", "Gita", "Shyam", "Rita", "Bishal", "Anita", "Hari", "Kiran"];
show("Original", $s);
echo "Total elements: " . count($s) . "<br>";
$k = array_search("Gita", $s);
echo "Search 'Gita': " . ($k !== false ? "found at index $k" : "not found") . "<br>";
$t = $s; sort($t);  show("Ascending", $t);
$t = $s; rsort($t); show("Descending", $t);
show("Reversed", array_reverse($s));
array_push($s, "Nabin", "Puja");  show("After array_push (end)", $s);
array_unshift($s, "Aarav");        show("After array_unshift (start)", $s);
array_pop($s);                     show("After array_pop (remove last)", $s);
array_shift($s);                   show("After array_shift (remove first)", $s);
$s = array_unique($s);             show("After array_unique", $s);
