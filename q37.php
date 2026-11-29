<?php
// Q37: Student class
class Student {
    public $roll;
    public $name;
    public $course;
    public $marks;

    public function display() {
        echo "Roll No: $this->roll<br>";
        echo "Name: $this->name<br>";
        echo "Course: $this->course<br>";
        echo "Marks: $this->marks<br>";
    }
}
$s = new Student();
$s->roll = 1;
$s->name = "Ram Bahadur";
$s->course = "BIM";
$s->marks = 85;
$s->display();
