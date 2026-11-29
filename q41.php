<?php
// Q41: abstract class + interface
interface Describable {
    public function describe();
}
abstract class Shape {
    abstract public function area();          // must be implemented by children
    public function show() { echo "Area = " . round($this->area(), 2) . "<br>"; }
}
class Circle extends Shape implements Describable {
    public function __construct(private float $r) {}
    public function area() { return M_PI * $this->r ** 2; }
    public function describe() { echo "Circle with radius $this->r<br>"; }
}
class Rectangle extends Shape implements Describable {
    public function __construct(private float $l, private float $w) {}
    public function area() { return $this->l * $this->w; }
    public function describe() { echo "Rectangle $this->l x $this->w<br>"; }
}
foreach ([new Circle(7), new Rectangle(4, 5)] as $shape) {
    $shape->describe();
    $shape->show();
}
// $x = new Shape();  // Error: cannot instantiate abstract class
