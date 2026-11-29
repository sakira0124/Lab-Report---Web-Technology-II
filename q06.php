<?php
// Q6: age in years -> approximate days
function ageInDays(int $years): int {
    return (int) round($years * 365.25);
}
echo "20 years = approx " . ageInDays(20) . " days";
