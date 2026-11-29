<?php
// Q25: searching, sorting, counting, processing array functions
function show($title, $v) { echo "<b>$title:</b> "; echo is_array($v) ? implode(", ", $v) : var_export($v, true); echo "<br>"; }
$n = [45, 12, 78, 23, 12, 90, 5];
show("Original", $n);
// Counting
show("count()", count($n));
show("array_sum()", array_sum($n));
show("array_product() of first 3", array_product(array_slice($n, 0, 3)));
show("array_count_values() (12 appears)", array_count_values($n)[12]);
// Searching
show("in_array(78)", in_array(78, $n));
show("array_search(23)", array_search(23, $n));
show("max / min", max($n) . " / " . min($n));
// Sorting
$a = $n; sort($a);  show("sort()", $a);
$a = $n; rsort($a); show("rsort()", $a);
$assoc = ['b' => 2, 'a' => 3, 'c' => 1];
$x = $assoc; asort($x); show("asort() (by value) keys", array_keys($x));
$x = $assoc; ksort($x); show("ksort() (by key) keys", array_keys($x));
// Processing
show("array_unique()", array_unique($n));
show("array_reverse()", array_reverse($n));
show("array_map() x2", array_map(fn($v) => $v * 2, $n));
show("array_filter() >30", array_filter($n, fn($v) => $v > 30));
show("array_reduce() sum", array_reduce($n, fn($c, $v) => $c + $v, 0));
show("array_slice(2,3)", array_slice($n, 2, 3));
show("array_merge()", array_merge([1, 2], [3, 4]));
show("array_keys(12)", array_keys($n, 12));
