<?php
// Q28: name, email, sentence processing
$r = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name']; $email = $_POST['email']; $sent = $_POST['sentence'];
    $cleanSent = trim(preg_replace('/\s+/', ' ', $sent));
    $letters = strtolower(preg_replace('/[^a-z0-9]/i', '', $cleanSent));
    $r = [
        ['Name',     $name,  ucwords(strtolower(trim(preg_replace('/\s+/', ' ', $name))))],
        ['Email',    $email, strtolower(trim($email))],
        ['Sentence', $sent,  $cleanSent],
    ];
    $words = str_word_count($cleanSent);
    $isPal = $letters !== '' && $letters === strrev($letters);
}
?>
<form method="post">
  Name: <input name="name" required><br>
  Email: <input name="email" required><br>
  Sentence: <input name="sentence" size="50" required><br>
  <button>Process</button>
</form>
<?php if ($r): ?>
<table border="1" cellpadding="6" cellspacing="0">
  <tr><th>Field</th><th>Original</th><th>Processed</th></tr>
  <?php foreach ($r as [$f, $o, $p]): ?><tr><td><?= $f ?></td><td>[<?= htmlspecialchars($o) ?>]</td><td>[<?= htmlspecialchars($p) ?>]</td></tr><?php endforeach; ?>
</table>
<p>Word count: <?= $words ?></p>
<p>Palindrome? <?= $isPal ? 'Yes' : 'No' ?></p>
<?php endif; ?>
