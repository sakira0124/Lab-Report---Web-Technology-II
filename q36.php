<?php
// Q36: sentence + student data processing
$res = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ---- sentence part ----
    $s = trim($_POST['sentence']); $find = trim($_POST['find']); $rep = trim($_POST['replace']);
    $pos = stripos($s, $find);
    $sentence = [
        'Characters' => strlen($s), 'Words' => str_word_count($s),
        'Uppercase' => strtoupper($s), 'Lowercase' => strtolower($s), 'Reversed' => strrev($s),
        "Position of '$find'" => $pos === false ? 'Not found' : $pos,
        "Replace '$find' -> '$rep'" => str_ireplace($find, $rep, $s),
    ];
    // ---- student part: lines "name,marks" ----
    $students = [];
    foreach (preg_split('/\R/', trim($_POST['students'])) as $line) {
        $p = explode(',', $line);
        if (count($p) === 2 && is_numeric(trim($p[1])) && trim($p[1]) >= 0) $students[ucwords(strtolower(trim($p[0])))] = (float)trim($p[1]);
    }
    if (trim($_POST['add_name']) !== '' && is_numeric($_POST['add_marks']) && $_POST['add_marks'] >= 0)
        $students[ucwords(strtolower(trim($_POST['add_name'])))] = (float)$_POST['add_marks'];   // adding
    $rem = ucwords(strtolower(trim($_POST['remove'])));
    $removed = false;
    if ($rem !== '' && isset($students[$rem])) { unset($students[$rem]); $removed = true; }     // removing
    $sn = ucwords(strtolower(trim($_POST['search'])));
    $searchMsg = $sn === '' ? '' : (isset($students[$sn]) ? "$sn found, marks = {$students[$sn]}" : "$sn not found");
    $sorted = $students; arsort($sorted);                                                      // sorting
    $count = count($students);
    $total = array_sum($students);
    $avg = $count ? $total / $count : 0;
}
?>
<form method="post">
  <h4>Sentence</h4>
  Sentence: <input name="sentence" size="50" required><br>
  Find: <input name="find" required> Replace with: <input name="replace" required>
  <h4>Students (one per line: name,marks)</h4>
  <textarea name="students" rows="5" cols="30" required>ram,78
sita,92
hari,65</textarea><br>
  Add: <input name="add_name" placeholder="name"> <input name="add_marks" placeholder="marks"><br>
  Remove name: <input name="remove"> Search name: <input name="search"><br>
  <button>Process</button>
</form>
<?php if (isset($sentence)): ?>
<h3>Sentence results</h3>
<table border="1" cellpadding="6" cellspacing="0">
  <?php foreach ($sentence as $k => $v): ?><tr><td><?= htmlspecialchars($k) ?></td><td><?= htmlspecialchars($v) ?></td></tr><?php endforeach; ?>
</table>
<h3>Student results</h3>
<p>Search: <?= htmlspecialchars($searchMsg ?: '-') ?> | Removed: <?= $removed ? 'Yes' : 'No' ?></p>
<table border="1" cellpadding="6" cellspacing="0">
  <tr><th>Rank</th><th>Name (sorted by marks)</th><th>Marks</th></tr>
  <?php $i = 1; foreach ($sorted as $n => $m): ?><tr><td><?= $i++ ?></td><td><?= htmlspecialchars($n) ?></td><td><?= $m ?></td></tr><?php endforeach; ?>
</table>
<p>Count: <?= $count ?> | Total: <?= $total ?> | Average: <?= round($avg, 2) ?></p>
<?php endif; ?>
