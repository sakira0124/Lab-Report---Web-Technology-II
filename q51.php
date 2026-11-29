<?php
// Q51: Nepal annual income tax, FY 2083/84 (Budget 2026/27), single schedule for resident individuals.
// Slabs: [upper limit of slab, rate]. CHECK these against the slabs given in your lab sheet/Finance Act.
$slabs = [
    [1000000, 0.01],        // first 10,00,000      @ 1%
    [500000,  0.10],        // next   5,00,000      @ 10%
    [1000000, 0.20],        // next  10,00,000      @ 20%
    [1500000, 0.27],        // next  15,00,000      @ 27%
    [INF,     0.29],        // above 40,00,000      @ 29%
];
$result = null; $error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $income = $_POST['income'] ?? '';
    if (!is_numeric($income) || $income < 0) {
        $error = "Enter a valid non-negative annual taxable income.";
    } else {
        $remaining = (float)$income; $total = 0; $rows = []; $from = 0;
        foreach ($slabs as [$size, $rate]) {
            if ($remaining <= 0) break;
            $part = min($remaining, $size);
            $tax = $part * $rate;
            $rows[] = [$from, $size === INF ? null : $from + $size, $rate * 100, $part, $tax];
            $total += $tax; $remaining -= $part; $from += $size;
        }
        $result = ['rows' => $rows, 'total' => $total, 'net' => $income - $total, 'income' => $income];
    }
}
?>
<h3>Nepal Income Tax Calculator (FY 2083/84)</h3>
<form method="post">
  Annual taxable income (Rs.): <input type="number" step="any" name="income" required>
  <button>Calculate</button>
</form>
<p style="color:red"><?= $error ?></p>
<?php if ($result): ?>
<p>Annual taxable income: Rs. <?= number_format($result['income'], 2) ?></p>
<table border="1" cellpadding="6" cellspacing="0">
  <tr><th>Slab</th><th>Rate</th><th>Income in slab</th><th>Tax</th></tr>
  <?php foreach ($result['rows'] as [$a, $b, $rate, $part, $tax]): ?>
  <tr>
    <td><?= number_format($a) ?> - <?= $b === null ? 'above' : number_format($b) ?></td>
    <td><?= $rate ?>%</td><td><?= number_format($part, 2) ?></td><td><?= number_format($tax, 2) ?></td>
  </tr>
  <?php endforeach; ?>
  <tr><th colspan="3">Total tax payable</th><th><?= number_format($result['total'], 2) ?></th></tr>
  <tr><th colspan="3">Net income after tax</th><th><?= number_format($result['net'], 2) ?></th></tr>
</table>
<?php endif; ?>
