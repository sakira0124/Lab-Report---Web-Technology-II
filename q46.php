<?php
// Q46: Student record system using CSV (roll, name, course, marks)
$file = __DIR__ . "/students.csv";

function readAll($file) {
    $rows = [];
    if (!file_exists($file)) return $rows;
    $h = fopen($file, "r");
    while (($r = fgetcsv($h, 0, ",", "\"", "\\")) !== false) if (count($r) === 4) $rows[] = $r;
    fclose($h);
    return $rows;
}
function writeAll($file, $rows) {
    $h = fopen($file, "w");
    flock($h, LOCK_EX);
    foreach ($rows as $r) fputcsv($h, $r, ",", "\"", "\\");
    flock($h, LOCK_UN);
    fclose($h);
}

$rows = readAll($file);
$msg = ""; $edit = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];
    $roll = trim($_POST['roll'] ?? ''); $name = trim($_POST['name'] ?? '');
    $course = trim($_POST['course'] ?? ''); $marks = trim($_POST['marks'] ?? '');

    if ($action === 'delete') {
        $rows = array_values(array_filter($rows, fn($r) => $r[0] !== $roll));
        writeAll($file, $rows); $msg = "Record deleted.";
    } else {
        if (!ctype_digit($roll) || $name === '' || $course === '' || !is_numeric($marks) || $marks < 0 || $marks > 100) {
            $msg = "Invalid input: roll must be a number, marks 0-100, no empty fields.";
        } elseif ($action === 'add') {
            if (in_array($roll, array_column($rows, 0), true)) $msg = "Roll number already exists.";
            else { $rows[] = [$roll, $name, $course, $marks]; writeAll($file, $rows); $msg = "Record added."; }
        } elseif ($action === 'update') {
            foreach ($rows as &$r) if ($r[0] === $roll) $r = [$roll, $name, $course, $marks];
            unset($r); writeAll($file, $rows); $msg = "Record updated.";
        }
    }
}
if (isset($_GET['edit'])) foreach ($rows as $r) if ($r[0] === $_GET['edit']) $edit = $r;

$q = trim($_GET['q'] ?? '');
$show = $q === '' ? $rows : array_filter($rows, fn($r) => stripos($r[0] . ' ' . $r[1] . ' ' . $r[2], $q) !== false);
?>
<h3>Student Record System</h3>
<p style="color:blue"><?= htmlspecialchars($msg) ?></p>
<form method="post">
  <input type="hidden" name="action" value="<?= $edit ? 'update' : 'add' ?>">
  Roll: <input name="roll" value="<?= $edit[0] ?? '' ?>" <?= $edit ? 'readonly' : '' ?>>
  Name: <input name="name" value="<?= htmlspecialchars($edit[1] ?? '') ?>">
  Course: <input name="course" value="<?= htmlspecialchars($edit[2] ?? '') ?>">
  Marks: <input name="marks" value="<?= $edit[3] ?? '' ?>">
  <button><?= $edit ? 'Update' : 'Add' ?></button>
</form>
<form method="get">Search: <input name="q" value="<?= htmlspecialchars($q) ?>"> <button>Search</button> <a href="q46.php">Show all</a></form>
<table border="1" cellpadding="6" cellspacing="0">
  <tr><th>Roll</th><th>Name</th><th>Course</th><th>Marks</th><th>Actions</th></tr>
  <?php foreach ($show as $r): ?>
  <tr>
    <td><?= $r[0] ?></td><td><?= htmlspecialchars($r[1]) ?></td><td><?= htmlspecialchars($r[2]) ?></td><td><?= $r[3] ?></td>
    <td>
      <a href="?edit=<?= $r[0] ?>">Edit</a>
      <form method="post" style="display:inline" onsubmit="return confirm('Delete?')">
        <input type="hidden" name="action" value="delete"><input type="hidden" name="roll" value="<?= $r[0] ?>">
        <button>Delete</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
