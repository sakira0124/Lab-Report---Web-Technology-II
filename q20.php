<?php
// Q20: largest of three integers
$out = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a = $_POST['a']; $b = $_POST['b']; $c = $_POST['c'];
    if ($a >= $b && $a >= $c)      $max = $a;
    elseif ($b >= $a && $b >= $c)  $max = $b;
    else                           $max = $c;
    $out = "Largest number = $max";
}
?>
<form method="post">
  <input type="number" name="a" required>
  <input type="number" name="b" required>
  <input type="number" name="c" required>
  <button>Find largest</button>
</form>
<p><?= $out ?></p>
