<?php
// Q19: first three characters added to both ends
function wrapFirstThree(string $s): string {
    $p = substr($s, 0, 3);    // gives whole string if shorter than 3
    return $p . $s . $p;
}
echo wrapFirstThree("Python") . "<br>";  // PytPythonPyt
echo wrapFirstThree("Hi");               // HiHiHi
