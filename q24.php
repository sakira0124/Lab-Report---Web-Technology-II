<?php
// Q24: multidimensional array -> mark sheet
$student = [
    'name' => 'Sita Sharma', 'roll' => 101, 'class' => 'BIM 4th Sem',
    'marks' => ['Web Technology II' => 78, 'Database' => 82, 'Networking' => 65, 'Accounting' => 54, 'Statistics' => 71]
];
$total = array_sum($student['marks']);
$count = count($student['marks']);
$percent = $total / $count;               // each subject out of 100
$passed = min($student['marks']) >= 40;
if ($percent >= 80) $grade = 'A'; elseif ($percent >= 70) $grade = 'B';
elseif ($percent >= 60) $grade = 'C'; elseif ($percent >= 40) $grade = 'D'; else $grade = 'F';
?>
<h3>Mark Sheet</h3>
<p>Name: <?= $student['name'] ?> | Roll: <?= $student['roll'] ?> | Class: <?= $student['class'] ?></p>
<table border="1" cellpadding="6" cellspacing="0">
  <tr><th>Subject</th><th>Full Marks</th><th>Obtained</th></tr>
  <?php foreach ($student['marks'] as $sub => $m): ?>
    <tr><td><?= $sub ?></td><td>100</td><td><?= $m ?></td></tr>
  <?php endforeach; ?>
  <tr><th colspan="2">Total</th><th><?= $total ?> / <?= $count * 100 ?></th></tr>
  <tr><th colspan="2">Percentage</th><th><?= number_format($percent, 2) ?>%</th></tr>
  <tr><th colspan="2">Grade</th><th><?= $grade ?></th></tr>
  <tr><th colspan="2">Result</th><th><?= $passed ? 'PASS' : 'FAIL' ?></th></tr>
</table>
