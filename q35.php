<?php
// Q35: multidimensional student array
$students = [
    ['roll' => 1, 'name' => 'ram bahadur thapa', 'course' => 'BIM', 'marks' => 78],
    ['roll' => 2, 'name' => 'SITA SHARMA',       'course' => 'BBA', 'marks' => 92],
    ['roll' => 3, 'name' => 'hari prasad',       'course' => 'BIM', 'marks' => 65],
    ['roll' => 4, 'name' => 'gita Karki',        'course' => 'BCA', 'marks' => 88],
    ['roll' => 5, 'name' => 'Bishal Rai',        'course' => 'BIM', 'marks' => 54],
];
// format names
foreach ($students as &$s) { $s['name'] = ucwords(strtolower($s['name'])); }
unset($s);

// search by roll number or name (GET ?q=)
$q = trim($_GET['q'] ?? '');
$found = [];
if ($q !== '') {
    foreach ($students as $s) {
        if ((string)$s['roll'] === $q || stripos($s['name'], $q) !== false) $found[] = $s;
    }
}
// sort by marks (descending)
usort($students, fn($a, $b) => $b['marks'] <=> $a['marks']);
$avg = array_sum(array_column($students, 'marks')) / count($students);
?>
<form method="get">Search roll/name: <input name="q" value="<?= htmlspecialchars($q) ?>"> <button>Search</button></form>
<?php if ($q !== ''): ?>
  <h4>Search result for "<?= htmlspecialchars($q) ?>"</h4>
  <?php if ($found): foreach ($found as $f) echo "{$f['roll']} - {$f['name']} - {$f['course']} - {$f['marks']}<br>"; else: echo "No student found."; endif; ?>
<?php endif; ?>
<h4>All records (sorted by marks, high to low)</h4>
<table border="1" cellpadding="6" cellspacing="0">
  <tr><th>Roll</th><th>Name</th><th>Course</th><th>Marks</th></tr>
  <?php foreach ($students as $s): ?>
  <tr><td><?= $s['roll'] ?></td><td><?= $s['name'] ?></td><td><?= $s['course'] ?></td><td><?= $s['marks'] ?></td></tr>
  <?php endforeach; ?>
  <tr><th colspan="3">Average Marks</th><th><?= round($avg, 2) ?></th></tr>
</table>
