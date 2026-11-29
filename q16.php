<?php
// Q16: add "if" at the beginning unless already there (PHP 8+)
function addIf(string $s): string {
    return str_starts_with($s, "if") ? $s : "if" . $s;
}
echo addIf("else") . "<br>";   // ifelse
echo addIf("if else");         // if else
