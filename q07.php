<?php
// Q7: Football points (win=3, draw=1, loss=0) with validation
function footballPoints(int $w, int $d, int $l): array {
    return ['played' => $w + $d + $l, 'points' => ($w * 3) + ($d * 1) + ($l * 0)];
}
$errors = [];
$result = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $in = [];
    foreach (['wins', 'draws', 'losses'] as $f) {
        $v = filter_var($_POST[$f] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
        if ($v === false) $errors[] = ucfirst($f) . " must be a non-negative whole number.";
        else $in[$f] = $v;
    }
    if (!$errors) $result = footballPoints($in['wins'], $in['draws'], $in['losses']);
}
?>
<form method="post">
  Wins: <input name="wins" required><br>
  Draws: <input name="draws" required><br>
  Losses: <input name="losses" required><br>
  <button>Calculate</button>
</form>
<?php
foreach ($errors as $e) echo "<p style='color:red'>$e</p>";
if ($result) echo "Total games played: {$result['played']}<br>Total points: {$result['points']}";
