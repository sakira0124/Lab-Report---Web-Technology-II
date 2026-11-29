<?php
// Q56: mark sheet from the database
require 'db.php';
$students = $pdo->query("SELECT id, rollno, name FROM students ORDER BY rollno")->fetchAll();
$sid = (int)($_GET['sid'] ?? 0);
$sheet = null;
if ($sid) {
    $st = $pdo->prepare("SELECT s.name, s.rollno, c.title AS course FROM students s JOIN courses c ON c.id = s.course_id WHERE s.id = ?");
    $st->execute([$sid]); $stu = $st->fetch();
    $m = $pdo->prepare("SELECT subject, full_marks, obtained FROM marks WHERE student_id = ?"); $m->execute([$sid]);
    $marks = $m->fetchAll();
    if ($stu && $marks) {
        $total = array_sum(array_column($marks, 'obtained'));
        $full  = array_sum(array_column($marks, 'full_marks'));
        $pct   = $total / $full * 100;
        $failed = count(array_filter($marks, fn($r) => $r['obtained'] < 0.4 * $r['full_marks'])) > 0;
        if ($failed) $grade = 'F';
        elseif ($pct >= 90) $grade = 'A+'; elseif ($pct >= 80) $grade = 'A';
        elseif ($pct >= 70) $grade = 'B'; elseif ($pct >= 60) $grade = 'C'; else $grade = 'D';
        $sheet = compact('stu', 'marks', 'total', 'full', 'pct', 'grade', 'failed');
    }
}
?>
<h3>Student Mark Sheet</h3>
<form method="get">
  Student: <select name="sid"><option value="">-- Select --</option>
    <?php foreach ($students as $s): ?><option value="<?= $s['id'] ?>" <?= $sid == $s['id'] ? 'selected' : '' ?>><?= $s['rollno'] ?> - <?= htmlspecialchars($s['name']) ?></option><?php endforeach; ?></select>
  <button>Show</button>
</form>
<?php if ($sheet): ?>
<p>Name: <b><?= htmlspecialchars($sheet['stu']['name']) ?></b> | Roll: <?= $sheet['stu']['rollno'] ?> | Course: <?= $sheet['stu']['course'] ?></p>
<table border="1" cellpadding="6" cellspacing="0">
  <tr><th>Subject</th><th>Full Marks</th><th>Obtained</th></tr>
  <?php foreach ($sheet['marks'] as $r): ?><tr><td><?= $r['subject'] ?></td><td><?= $r['full_marks'] ?></td><td><?= $r['obtained'] ?></td></tr><?php endforeach; ?>
  <tr><th>Total</th><th><?= $sheet['full'] ?></th><th><?= $sheet['total'] ?></th></tr>
  <tr><th colspan="2">Percentage</th><th><?= number_format($sheet['pct'], 2) ?>%</th></tr>
  <tr><th colspan="2">Grade</th><th><?= $sheet['grade'] ?></th></tr>
  <tr><th colspan="2">Result</th><th><?= $sheet['failed'] ? 'FAIL' : 'PASS' ?></th></tr>
</table>
<?php elseif ($sid): echo "<p>No marks found for this student.</p>"; endif; ?>
