<?php
// Q33: array_slice() and array_splice()
function show($t, $a) { echo "<b>$t</b>: " . implode(", ", $a) . "<br>"; }
$s = ["Ram", "Sita", "Hari", "Gita", "Shyam", "Rita", "Bishal", "Anita", "Rohan", "Kiran"];
show("Original", $s);

$part = array_slice($s, 2, 3);          // extract (does NOT change $s)
show("array_slice(2,3) result", $part);
show("Array after slice (unchanged)", $s);

$removed = array_splice($s, 1, 2);      // remove 2 elements from index 1
show("array_splice remove (removed)", $removed);
show("Array after removal", $s);

array_splice($s, 2, 2, ["Nabin", "Puja"]);   // replace 2 elements from index 2
show("After replacing index 2-3 with Nabin, Puja", $s);

array_splice($s, 1, 0, ["Aarav"]);      // insert without removing
show("After inserting Aarav at index 1", $s);
