<?php
// Q14: minimum cars. Each car carries 5 people (1 driver + 4 passengers).
function carsRequired(int $people): int {
    return (int) ceil($people / 5);
}
foreach ([1, 5, 6, 12, 25] as $p) {
    echo "$p people => " . carsRequired($p) . " car(s)<br>";
}
