<?php
// Q3: minutes -> seconds
function minutesToSeconds(int $minutes): int {
    return $minutes * 60;
}
echo "5 minutes = " . minutesToSeconds(5) . " seconds<br>";
echo "12 minutes = " . minutesToSeconds(12) . " seconds";
