<?php
// Q22: simple interest
$out = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $p = (float)$_POST['principal'];
    $r = (float)$_POST['rate'];
    $t = (float)$_POST['time'];
    if ($p < 0 || $r < 0 || $t < 0) {
        $out = "Values cannot be negative.";
    } else {
        $si = ($p * $r * $t) / 100;
        $out = "Simple Interest = $si<br>Total Amount = " . ($p + $si);
    }
}
?>
<form method="post">
  Principal: <input type="number" step="any" name="principal" required><br>
  Rate (%): <input type="number" step="any" name="rate" required><br>
  Time (years): <input type="number" step="any" name="time" required><br>
  <button>Calculate</button>
</form>
<p><?= $out ?></p>
