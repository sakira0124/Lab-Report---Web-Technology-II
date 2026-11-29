<?php
// Q44: namespaces (multiple namespaces in one file use braces)
namespace School {
    class Student {
        public function who() { return "School\\Student"; }
    }
    function hello() { return "Hello from School namespace"; }
}
namespace College {
    class Student {
        public function who() { return "College\\Student"; }
    }
}
namespace {   // global namespace
    use School\Student as SchoolStudent;
    use College\Student;

    $a = new SchoolStudent();
    $b = new Student();
    $c = new \School\Student();      // fully qualified name
    echo $a->who() . "<br>";
    echo $b->who() . "<br>";
    echo $c->who() . "<br>";
    echo School\hello();
}
