<?php
// Q55: search & filter students by course, status, roll number
require 'db.php';
$courses = $pdo->query("SELECT id, title FROM courses")->fetchAll();
$course = $_GET['course'] ?? ''; $status = $_GET['status'] ?? ''; $roll = trim($_GET['roll'] ?? '');

$sql = "SELECT s.rollno, s.name, c.title AS course, s.fee, s.phone, s.status FROM students s JOIN courses c ON c.id = s.course_id WHERE 1=1";
$params = [];
if ($course !== '')            { $sql .= " AND s.course_id = ?";   $params[] = (int)$course; }
if (in_array($status, ['active', 'inactive'], true)) { $sql .= " AND s.status = ?"; $params[] = $status; }
if ($roll !== '')              { $sql .= " AND s.rollno LIKE ?";   $params[] = "%$roll%"; }
$st = $pdo->prepare($sql . " ORDER BY s.rollno"); $st->execute($params);
$rows = $st->fetchAll();
?>
<h3>Search / Filter Students</h3>
<form method="get">
  Course: <select name="course"><option value="">All</option>
    <?php foreach ($courses as $c): ?><option value="<?= $c['id'] ?>" <?= $course == $c['id'] ? 'selected' : '' ?>><?= $c['title'] ?></option><?php endforeach; ?></select>
  Status: <select name="status"><option value="">All</option>
    <?php foreach (['active', 'inactive'] as $s): ?><option <?= $status === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select>
  Roll no: <input name="roll" value="<?= htmlspecialchars($roll) ?>">
  <button>Filter</button> <a href="q55.php">Reset</a>
</form>
<p>Found <?= count($rows) ?> record(s)</p>
<table border="1" cellpadding="6" cellspacing="0">
  <tr><th>Roll No</th><th>Name</th><th>Course</th><th>Fee</th><th>Phone</th><th>Status</th></tr>
  <?php foreach ($rows as $r): ?>
  <tr><td><?= $r['rollno'] ?></td><td><?= htmlspecialchars($r['name']) ?></td><td><?= $r['course'] ?></td><td><?= $r['fee'] ?></td><td><?= $r['phone'] ?></td><td><?= $r['status'] ?></td></tr>
  <?php endforeach; ?>
</table>
