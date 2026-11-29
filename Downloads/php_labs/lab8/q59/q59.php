<?php
// Q59: login form validation (demo credentials: admin / Admin@123)
$validUser = 'admin';
$validHash = '$2y$10$b06dnUhR1SHTGNRbrzembOQxV7JdoXWCvv/pU/6Gax0hOEEvln6AW';
$errors = []; $success = false; $u = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username'] ?? ''); $p = $_POST['password'] ?? '';
    if ($u === '') $errors[] = "Username is required.";
    if ($p === '') $errors[] = "Password is required.";
    if (!$errors && !($u === $validUser && password_verify($p, $validHash))) $errors[] = "Invalid username or password.";
    $success = !$errors;
}
?>
<h3>Login</h3>
<?php foreach ($errors as $e) echo "<p style='color:red'>$e</p>"; ?>
<?php if ($success) echo "<p style='color:green'>Login successful. Welcome, " . htmlspecialchars($u) . "!</p>"; ?>
<form method="post">
  Username: <input name="username" value="<?= htmlspecialchars($u) ?>"><br><br>
  Password: <input type="password" name="password"><br><br>
  <button>Login</button>
</form>
