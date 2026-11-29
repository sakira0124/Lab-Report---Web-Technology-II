<?php
// Q57 page 2: display the cookie value
if (isset($_COOKIE['username'])) {
    echo "Hello, " . htmlspecialchars($_COOKIE['username']) . "! (read from cookie)";
} else {
    echo "No cookie found. <a href='set_cookie.php'>Set it first</a>.";
}
