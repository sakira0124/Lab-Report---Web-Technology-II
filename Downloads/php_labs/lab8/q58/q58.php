<?php
// Q58: create, access, destroy a cookie
$action = $_GET['action'] ?? '';
if ($action === 'create') {
    setcookie('user', 'Ram Bahadur', time() + 3600, '/');
    header("Location: q58.php?msg=" . urlencode("Cookie created successfully."));
    exit;
}
if ($action === 'destroy') {
    setcookie('user', '', time() - 3600, '/');      // expire in the past
    header("Location: q58.php?msg=" . urlencode("Cookie destroyed."));
    exit;
}
?>
<h3>Cookie Demo</h3>
<?php if (isset($_GET['msg'])) echo "<p style='color:green'>" . htmlspecialchars($_GET['msg']) . "</p>"; ?>
<p><a href="?action=create">Create cookie</a> | <a href="q58.php">Access cookie</a> | <a href="?action=destroy">Destroy cookie</a></p>
<?php
if (isset($_COOKIE['user'])) echo "Cookie value: " . htmlspecialchars($_COOKIE['user']);
else echo "Cookie 'user' is not set.";
