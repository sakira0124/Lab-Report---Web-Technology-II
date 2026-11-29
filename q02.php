<?php
// Q2: Area of circle with PI as constant
define('PI_VALUE', 3.14159);
$msg = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $r = $_POST['radius'] ?? '';
    if (is_numeric($r) && $r >= 0) {
        $msg = "Area = " . round(PI_VALUE * $r * $r, 2);
    } else {
        $msg = "<span style='color:red'>Enter a valid non-negative radius.</span>";
    }
}
?>
<form method="post">
  Radius: <input type="number" step="any" name="radius" required>
  <button>Calculate</button>
</form>
<p><?= $msg ?></p>
