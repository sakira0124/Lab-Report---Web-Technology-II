<?php
// Q40: inheritance
class Person {
    protected $name; protected $age;
    public function __construct($name, $age) { $this->name = $name; $this->age = $age; }
    public function info() { return "Name: $this->name, Age: $this->age"; }
}
class Student extends Person {
    private $course;
    public function __construct($name, $age, $course) {
        parent::__construct($name, $age);
        $this->course = $course;
    }
    public function info() { return parent::info() . ", Course: $this->course"; }
}
class Teacher extends Person {
    private $subject;
    public function __construct($name, $age, $subject) {
        parent::__construct($name, $age);
        $this->subject = $subject;
    }
    public function info() { return parent::info() . ", Subject: $this->subject"; }
}
$s = new Student("Sita", 20, "BIM");
$t = new Teacher("Basanta", 35, "Web Technology II");
echo "Student -> " . $s->info() . "<br>";
echo "Teacher -> " . $t->info();
