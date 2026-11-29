<?php
// Q23: associative array shown in HTML table
$info = [
    'name'    => 'Ram Bahadur',
    'address' => 'Lalitpur',
    'email'   => 'info@ram.com',
    'phone'   => 98454545,
    'website' => 'www.ram.com'
];
?>
<table border="1" cellpadding="6" cellspacing="0">
  <tr><th>Field</th><th>Value</th></tr>
  <?php foreach ($info as $key => $value): ?>
    <tr><td><?= ucfirst($key) ?></td><td><?= htmlspecialchars($value) ?></td></tr>
  <?php endforeach; ?>
</table>
