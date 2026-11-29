<?php
// Q60: login with session + "remember username" cookie. Demo user: admin / Admin@123
session_start();
if (isset($_SESSION['user'])) { header("Location: dashboard.php"); exit; }
$validUser = 'admin';
$validHash = '$2y$10$b06dnUhR1SHTGNRbrzembOQxV7JdoXWCvv/pU/6Gax0hOEEvln6AW';
$error = ""; $u = $_COOKIE['remember_user'] ?? '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username'] ?? ''); $p = $_POST['password'] ?? '';
    if ($u === $validUser && password_verify($p, $validHash)) {
        session_regenerate_id(true);
        $_SESSION['user'] = $u;
        if (!empty($_POST['remember'])) setcookie('remember_user', $u, time() + 7 * 86400, '/');
        else setcookie('remember_user', '', time() - 3600, '/');
        header("Location: dashboard.php"); exit;
    }
    $error = "Invalid username or password.";
}
?>
<h3>Login</h3>
<p style="color:red"><?= $error ?></p>
<form method="post">
  Username: <input name="username" value="<?= htmlspecialchars($u) ?>"><br><br>
  Password: <input type="password" name="password"><br><br>
  <label><input type="checkbox" name="remember" <?= $u ? 'checked' : '' ?>> Remember my username</label><br><br>
  <button>Login</button>
</form>
