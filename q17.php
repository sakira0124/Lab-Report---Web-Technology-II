<?php
// Q17: repeat first two characters four times
function repeatFirstTwo(string $s): string {
    if (strlen($s) < 2) return $s;
    return str_repeat(substr($s, 0, 2), 4);
}
echo repeatFirstTwo("Python") . "<br>";  // PyPyPyPy
echo repeatFirstTwo("a");                // a
