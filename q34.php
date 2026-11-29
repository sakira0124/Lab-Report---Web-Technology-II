<?php
// Q34: word frequency
$out = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sentence = strtolower(trim($_POST['sentence']));
    $words = str_word_count($sentence, 1);      // sentence -> array of words
    $freq = array_count_values($words);
    arsort($freq);
    $out = ['total' => count($words), 'freq' => $freq];
}
?>
<form method="post">
  Sentence: <input name="sentence" size="60" required> <button>Count</button>
</form>
<?php if ($out): ?>
<p>Total words: <?= $out['total'] ?></p>
<table border="1" cellpadding="6" cellspacing="0">
  <tr><th>Word</th><th>Frequency</th></tr>
  <?php foreach ($out['freq'] as $w => $c): ?><tr><td><?= htmlspecialchars($w) ?></td><td><?= $c ?></td></tr><?php endforeach; ?>
</table>
<?php endif; ?>
