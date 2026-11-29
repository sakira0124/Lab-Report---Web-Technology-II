<?php
// Q42: static properties and methods
class Counter {
    public static int $count = 0;
    const COMPANY = "BIM College";

    public function __construct() { self::$count++; }
    public static function showCount() { return "Objects created: " . self::$count; }
    public static function welcome()   { return "Welcome to " . self::COMPANY; }
}
echo Counter::welcome() . "<br>";
new Counter(); new Counter(); new Counter();
echo Counter::showCount() . "<br>";        // called without creating an object
echo "Direct access: " . Counter::$count;
