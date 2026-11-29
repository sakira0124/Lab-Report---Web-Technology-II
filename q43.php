<?php
// Q43: try, catch, throw, finally
class InvalidAgeException extends Exception {}

function checkAge($age) {
    if (!is_numeric($age))  throw new InvalidArgumentException("Age must be a number.");
    if ($age < 0 || $age > 120) throw new InvalidAgeException("Age must be between 0 and 120.");
    return (int)$age;
}
$msg = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $age = checkAge($_POST['age']);
        $msg = "<span style='color:green'>Valid age: $age</span>";
    } catch (InvalidAgeException $e) {
        $msg = "<span style='color:red'>Range error: " . $e->getMessage() . "</span>";
    } catch (InvalidArgumentException $e) {
        $msg = "<span style='color:red'>Input error: " . $e->getMessage() . "</span>";
    } finally {
        $msg .= "<br><small>Finally block: validation finished.</small>";
    }
}
?>
<form method="post">Age: <input name="age"> <button>Check</button></form>
<p><?= $msg ?></p>
