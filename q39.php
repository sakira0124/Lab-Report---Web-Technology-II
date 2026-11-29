<?php
// Q39: public, private, protected
class Employee {
    public $name = "Ram";
    private $salary = 50000;
    protected $department = "IT";

    public function showAll() {
        echo "Name: $this->name, Salary: $this->salary, Dept: $this->department<br>";
        $this->secret();
    }
    private function secret()     { echo "Private method called<br>"; }
    protected function internal() { echo "Protected method called<br>"; }
}
class Manager extends Employee {
    public function test() {
        echo "Child can access protected dept: $this->department<br>";
        $this->internal();
        // echo $this->salary;   // Not accessible: private
    }
}
$e = new Employee();
echo "Public name from outside: $e->name<br>";
$e->showAll();
$m = new Manager();
$m->test();
// echo $e->salary;       // Fatal error: private
// echo $e->department;   // Fatal error: protected
// $e->secret();          // Fatal error: private method
