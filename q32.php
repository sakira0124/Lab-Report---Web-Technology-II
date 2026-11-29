<?php
// Q32: associative array of name => marks
$m = ["Ram" => 78, "Sita" => 92, "Hari" => 65, "Gita" => 88, "Bishal" => 54];
function showAssoc($t, $a) {
    echo "<b>$t</b><br>";
    foreach ($a as $k => $v) echo "$k => $v<br>";
}
echo "Keys: " . implode(", ", array_keys($m)) . "<br>";
echo "Values: " . implode(", ", array_values($m)) . "<br>";
echo "Search 'Hari': " . (array_key_exists("Hari", $m) ? "found, marks = {$m['Hari']}" : "not found") . "<br><br>";
$t = $m; ksort($t);  showAssoc("Name ascending (ksort)", $t);
$t = $m; krsort($t); showAssoc("Name descending (krsort)", $t);
$t = $m; asort($t);  showAssoc("Marks ascending (asort)", $t);
$t = $m; arsort($t); showAssoc("Marks descending (arsort)", $t);
