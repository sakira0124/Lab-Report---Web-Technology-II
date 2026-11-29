<?php require 'auth.php'; ?>
<h3>Dashboard (auto logout after <?= TIMEOUT ?> seconds of inactivity)</h3>
<p>Welcome, <?= htmlspecialchars($_SESSION['user']) ?>. Wait <?= TIMEOUT ?> seconds and refresh this page to see the timeout.</p>
<p><a href="dashboard.php">Refresh (counts as activity)</a> | <a href="logout.php">Logout</a></p>
