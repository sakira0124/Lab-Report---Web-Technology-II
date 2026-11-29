<?php
// Q26: string functions on a sentence
$r = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $s = $_POST['sentence']; $find = $_POST['find']; $rep = $_POST['replace'];
    $pos = stripos($s, $find);
    $r = [
        'Number of characters' => strlen($s),
        'Number of words'      => str_word_count($s),
        'Uppercase'            => strtoupper($s),
        'Lowercase'            => strtolower($s),
        'Reversed'             => strrev($s),
        'Trimmed'              => trim($s),
        "Position of '$find'"  => $pos === false ? 'Not found' : $pos,
        "After replacing '$find' with '$rep'" => str_ireplace($find, $rep, $s),
    ];
}
?>
<form method="post">
  Sentence: <input name="sentence" size="50" required><br>
  Word to find: <input name="find" required>
  Replace with: <input name="replace" required><br>
  <button>Process</button>
</form>
<?php if ($r): ?>
<table border="1" cellpadding="6" cellspacing="0">
  <?php foreach ($r as $k => $v): ?><tr><td><?= htmlspecialchars($k) ?></td><td><?= htmlspecialchars($v) ?></td></tr><?php endforeach; ?>
</table>
<?php endif; ?>
