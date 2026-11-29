<?php
// Q18: last character added to both ends
function wrapLast(string $s): string {
    $c = substr($s, -1);
    return $c . $s . $c;
}
echo wrapLast("Hello");  // oHelloo
