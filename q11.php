<?php
// Q11: area of triangle or parallelogram
function area($base, $height, $shape) {
    switch (strtolower($shape)) {
        case 'triangle':      return 0.5 * $base * $height;
        case 'parallelogram': return $base * $height;
        default:              return "Unknown shape";
    }
}
echo "Triangle: " . area(10, 4, 'triangle') . "<br>";
echo "Parallelogram: " . area(10, 4, 'parallelogram') . "<br>";
echo "Circle: " . area(10, 4, 'circle');
