<?php
// Q47: Registration form with server-side validation
$courses = ['BIM', 'BBA', 'BCA', 'BBS'];
$fields = ['name', 'address', 'username', 'email', 'website', 'phone', 'gender', 'course'];
$v = array_fill_keys($fields, '');
$errors = []; $success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($fields as $f) $v[$f] = trim($_POST[$f] ?? '');
    $password = $_POST['password'] ?? '';

    if (!preg_match('/^[A-Za-z ]{3,50}$/', $v['name']))
        $errors['name'] = "Name must be 3-50 letters/spaces only.";
    if (!preg_match('/^[A-Za-z0-9 ,.\-\/]{3,100}$/', $v['address']))
        $errors['address'] = "Address must be 3-100 characters (letters, digits, , . - /).";
    if (!preg_match('/^[A-Za-z][A-Za-z0-9_]{3,14}$/', $v['username']))
        $errors['username'] = "Username: 4-15 chars, start with a letter, only letters/digits/underscore.";
    if (!filter_var($v['email'], FILTER_VALIDATE_EMAIL))
        $errors['email'] = "Enter a valid email address.";
    if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/', $password))
        $errors['password'] = "Password: min 8 chars with uppercase, lowercase, digit and special character.";
    if (!filter_var($v['website'], FILTER_VALIDATE_URL))
        $errors['website'] = "Enter a valid URL (e.g. https://example.com).";
    if (!preg_match('/^9[678]\d{8}$/', $v['phone']))
        $errors['phone'] = "Phone must be a 10-digit Nepali mobile number (98/97/96...).";
    if (!in_array($v['gender'], ['Male', 'Female', 'Other'], true))
        $errors['gender'] = "Select a gender.";
    if (!in_array($v['course'], $courses, true))
        $errors['course'] = "Select a course.";

    $success = !$errors;
}
function err($k) { global $errors; return isset($errors[$k]) ? "<span style='color:red'>{$errors[$k]}</span>" : ''; }
function val($k) { global $v; return htmlspecialchars($v[$k]); }
?>
<h3>Registration Form</h3>
<?php if ($success): ?>
  <p style="color:green"><b>Registration successful! All data is valid.</b></p>
<?php endif; ?>
<form method="post" novalidate>
  Name: <input name="name" value="<?= val('name') ?>"> <?= err('name') ?><br><br>
  Address: <input name="address" value="<?= val('address') ?>"> <?= err('address') ?><br><br>
  Username: <input name="username" value="<?= val('username') ?>"> <?= err('username') ?><br><br>
  Email: <input name="email" value="<?= val('email') ?>"> <?= err('email') ?><br><br>
  Password: <input type="password" name="password"> <?= err('password') ?><br><br>
  Website: <input name="website" value="<?= val('website') ?>"> <?= err('website') ?><br><br>
  Phone: <input name="phone" value="<?= val('phone') ?>"> <?= err('phone') ?><br><br>
  Gender:
  <?php foreach (['Male', 'Female', 'Other'] as $g): ?>
    <label><input type="radio" name="gender" value="<?= $g ?>" <?= $v['gender'] === $g ? 'checked' : '' ?>> <?= $g ?></label>
  <?php endforeach; ?> <?= err('gender') ?><br><br>
  Course:
  <select name="course">
    <option value="">-- Select --</option>
    <?php foreach ($courses as $c): ?><option <?= $v['course'] === $c ? 'selected' : '' ?>><?= $c ?></option><?php endforeach; ?>
  </select> <?= err('course') ?><br><br>
  <button>Register</button>
</form>
