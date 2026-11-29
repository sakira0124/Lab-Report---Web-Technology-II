<?php
// Q27: two strings + email
$r = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a = $_POST['s1']; $b = $_POST['s2']; $email = trim($_POST['email']); $sub = $_POST['sub'];
    $r = [
        'strcmp (case-sensitive)'   => strcmp($a, $b) . ' (0 means equal)',
        'strcasecmp (ignore case)'  => strcasecmp($a, $b) . ' (0 means equal)',
        "Is '$sub' in string 1?"    => strpos($a, $sub) !== false ? 'Yes, at position ' . strpos($a, $sub) : 'No',
        'Substring of string 1 (first 4 chars)' => substr($a, 0, 4),
        'Username (before @)'       => strstr($email, '@', true),
        'Domain (after @)'          => substr(strstr($email, '@'), 1),
    ];
}
?>
<form method="post">
  String 1: <input name="s1" required> String 2: <input name="s2" required><br>
  Substring to search: <input name="sub" required><br>
  Email: <input type="email" name="email" required><br>
  <button>Run</button>
</form>
<?php if ($r): ?>
<table border="1" cellpadding="6" cellspacing="0">
  <?php foreach ($r as $k => $v): ?><tr><td><?= htmlspecialchars($k) ?></td><td><?= htmlspecialchars($v) ?></td></tr><?php endforeach; ?>
</table>
<?php endif; ?>
