<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit; }   // protected page
?>
<h3>Dashboard</h3>
<p>Welcome, <b><?= htmlspecialchars($_SESSION['user']) ?></b>! This page is only visible after login.</p>
<p><a href="logout.php">Logout</a></p>
