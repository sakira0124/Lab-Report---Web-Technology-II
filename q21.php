<?php
// Q21: last three characters to uppercase
function upperLast3(string $s): string {
    if (strlen($s) < 3) return strtoupper($s);
    return substr($s, 0, -3) . strtoupper(substr($s, -3));
}
echo upperLast3("Python") . "<br>";  // PytHON
echo upperLast3("Hi");               // HI
