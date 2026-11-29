<?php
// Include at the top of every protected page. Timeout = 60 seconds of inactivity (change as needed).
const TIMEOUT = 60;
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit; }
if (time() - ($_SESSION['last_activity'] ?? 0) > TIMEOUT) {
    session_unset();
    session_destroy();
    header("Location: login.php?timeout=1");
    exit;
}
$_SESSION['last_activity'] = time();   // refresh on every request
