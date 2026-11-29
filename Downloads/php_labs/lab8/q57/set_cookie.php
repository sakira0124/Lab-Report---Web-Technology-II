<?php
// Q57 page 1: create a cookie with the user's name (must run before any output)
$msg = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['username'] ?? '');
    if (preg_match('/^[A-Za-z ]{2,40}$/', $name)) {
        setcookie('username', $name, time() + 3600, '/');   // valid for 1 hour
        $msg = "Cookie set for $name. <a href='show_cookie.php'>Go to the next page</a>";
    } else {
        $msg = "Enter a valid name (letters only).";
    }
}
?>
<form method="post">Your name: <input name="username"> <button>Save in cookie</button></form>
<p><?= $msg ?></p>
