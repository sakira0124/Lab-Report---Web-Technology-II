<?php
// Q50: User registration - validate username, email, DOB, phone, then store (CSV file)
$v = ['username' => '', 'email' => '', 'dob' => '', 'phone' => ''];
$errors = []; $success = false;
$file = __DIR__ . "/users.csv";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($v as $k => $_) $v[$k] = trim($_POST[$k] ?? '');

    if (!preg_match('/^[A-Za-z][A-Za-z0-9_]{3,14}$/', $v['username']))
        $errors['username'] = "Username: 4-15 chars, start with a letter, letters/digits/underscore only.";
    if (!filter_var($v['email'], FILTER_VALIDATE_EMAIL))
        $errors['email'] = "Invalid email address.";

    $d = DateTime::createFromFormat('Y-m-d', $v['dob']);
    if (!$d || $d->format('Y-m-d') !== $v['dob']) {
        $errors['dob'] = "Enter a valid date (YYYY-MM-DD).";
    } else {
        $age = $d->diff(new DateTime())->y;
        if ($d > new DateTime()) $errors['dob'] = "Date of birth cannot be in the future.";
        elseif ($age < 16)       $errors['dob'] = "You must be at least 16 years old.";
    }
    if (!preg_match('/^9[678]\d{8}$/', $v['phone']))
        $errors['phone'] = "Phone must be a 10-digit Nepali mobile number.";

    if (!$errors) {
        // duplicate check
        if (file_exists($file)) {
            $h = fopen($file, "r");
            while (($r = fgetcsv($h, 0, ",", "\"", "\\")) !== false) {
                if (strcasecmp($r[0], $v['username']) === 0) $errors['username'] = "Username already taken.";
            }
            fclose($h);
        }
    }
    if (!$errors) {
        $h = fopen($file, "a");
        fputcsv($h, [$v['username'], $v['email'], $v['dob'], $v['phone']], ",", "\"", "\\");
        fclose($h);
        $success = true;
        $v = array_map(fn($x) => '', $v);
    }
}
function err($k) { global $errors; return isset($errors[$k]) ? "<span style='color:red'>{$errors[$k]}</span>" : ''; }
?>
<h3>User Registration</h3>
<?php if ($success) echo "<p style='color:green'>User registered and saved successfully.</p>"; ?>
<form method="post" novalidate>
  Username: <input name="username" value="<?= htmlspecialchars($v['username']) ?>"> <?= err('username') ?><br><br>
  Email: <input name="email" value="<?= htmlspecialchars($v['email']) ?>"> <?= err('email') ?><br><br>
  Date of Birth: <input type="date" name="dob" value="<?= htmlspecialchars($v['dob']) ?>"> <?= err('dob') ?><br><br>
  Phone: <input name="phone" value="<?= htmlspecialchars($v['phone']) ?>"> <?= err('phone') ?><br><br>
  <button>Register</button>
</form>
