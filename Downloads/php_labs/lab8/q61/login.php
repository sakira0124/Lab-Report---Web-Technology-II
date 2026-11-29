<?php
// Q61: demo user admin / Admin@123
session_start();
$validHash = '$2y$10$b06dnUhR1SHTGNRbrzembOQxV7JdoXWCvv/pU/6Gax0hOEEvln6AW';
$error = "";
if (isset($_GET['timeout'])) $error = "Session expired due to inactivity. Please login again.";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['username'] ?? '') === 'admin' && password_verify($_POST['password'] ?? '', $validHash)) {
        session_regenerate_id(true);
        $_SESSION['user'] = 'admin';
        $_SESSION['last_activity'] = time();
        header("Location: dashboard.php"); exit;
    }
    $error = "Invalid username or password.";
}
?>
<h3>Login</h3>
<p style="color:red"><?= $error ?></p>
<form method="post">
  Username: <input name="username"><br><br>
  Password: <input type="password" name="password"><br><br>
  <button>Login</button>
</form>
