<?php
// Q1: Data types, echo/print, print_r/var_dump, type checking
$name = "Ram";            // string
$age = 21;                // integer
$gpa = 3.85;              // float
$isStudent = true;        // boolean
$courses = ["PHP", "MySQL", "Laravel"]; // array
$nothing = null;          // NULL

echo "Name: $name<br>";
print "Age: $age<br>";
echo "GPA: $gpa<br>";
echo "Is student: " . var_export($isStudent, true) . "<br>";

echo "<pre>";
print_r($courses);
var_dump($courses);
var_dump($nothing);

$vars = compact('name', 'age', 'gpa', 'isStudent', 'courses', 'nothing');
foreach ($vars as $k => $v) {
    echo "$k is of type " . gettype($v) . "\n";
}
echo "is_int(age): " . var_export(is_int($age), true) . "\n";
echo "is_string(name): " . var_export(is_string($name), true) . "\n";
echo "is_array(courses): " . var_export(is_array($courses), true) . "\n";
echo "</pre>";
