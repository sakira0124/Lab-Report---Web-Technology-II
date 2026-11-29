<?php
// Q54 (part 2): CRUD for students (course_id is a foreign key)
require 'db.php';
$errors = []; $msg = ""; $edit = null;
$courses = $pdo->query("SELECT id, title FROM courses WHERE status='active'")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action']; $id = (int)($_POST['id'] ?? 0);
    if ($action === 'delete') {
        $pdo->prepare("DELETE FROM students WHERE id=?")->execute([$id]); $msg = "Student deleted.";
    } else {
        $d = array_map('trim', array_intersect_key($_POST, array_flip(['name', 'course_id', 'fee', 'rollno', 'phone', 'address', 'dob', 'status'])));
        if (!preg_match('/^[A-Za-z ]{3,100}$/', $d['name'])) $errors[] = "Name must be 3-100 letters.";
        if (!in_array((int)$d['course_id'], array_column($courses, 'id'))) $errors[] = "Select a valid active course.";
        if (!is_numeric($d['fee']) || $d['fee'] < 0) $errors[] = "Fee must be a non-negative number.";
        if (!preg_match('/^[A-Za-z0-9\-]{2,20}$/', $d['rollno'])) $errors[] = "Invalid roll number.";
        if (!preg_match('/^9[678]\d{8}$/', $d['phone'])) $errors[] = "Phone must be 10 digits (98/97/96...).";
        $dt = DateTime::createFromFormat('Y-m-d', $d['dob']);
        if (!$dt || $dt->format('Y-m-d') !== $d['dob']) $errors[] = "Invalid date of birth.";
        if (!in_array($d['status'], ['active', 'inactive'], true)) $errors[] = "Invalid status.";
        if (!$errors) {
            try {
                if ($action === 'add')
                    $pdo->prepare("INSERT INTO students (name,course_id,fee,rollno,phone,address,dob,status) VALUES (?,?,?,?,?,?,?,?)")
                        ->execute([$d['name'], $d['course_id'], $d['fee'], $d['rollno'], $d['phone'], $d['address'], $d['dob'], $d['status']]);
                else
                    $pdo->prepare("UPDATE students SET name=?,course_id=?,fee=?,rollno=?,phone=?,address=?,dob=?,status=? WHERE id=?")
                        ->execute([$d['name'], $d['course_id'], $d['fee'], $d['rollno'], $d['phone'], $d['address'], $d['dob'], $d['status'], $id]);
                $msg = $action === 'add' ? "Student added." : "Student updated.";
            } catch (PDOException $e) { $errors[] = "Roll number already exists."; $edit = $d + ['id' => $id]; }
        } else $edit = $d + ['id' => $id];
    }
}
if (isset($_GET['edit'])) { $st = $pdo->prepare("SELECT * FROM students WHERE id=?"); $st->execute([(int)$_GET['edit']]); $edit = $st->fetch(); }
$rows = $pdo->query("SELECT s.*, c.title AS course FROM students s JOIN courses c ON c.id = s.course_id ORDER BY s.id")->fetchAll();
function e($k) { global $edit; return htmlspecialchars($edit[$k] ?? ''); }
?>
<h3>Students</h3> <a href="q54_courses.php">Go to Courses</a>
<p style="color:green"><?= $msg ?></p>
<?php foreach ($errors as $er) echo "<p style='color:red'>$er</p>"; ?>
<form method="post">
  <input type="hidden" name="action" value="<?= !empty($edit['id']) ? 'update' : 'add' ?>">
  <input type="hidden" name="id" value="<?= e('id') ?>">
  Name: <input name="name" value="<?= e('name') ?>">
  Course: <select name="course_id"><?php foreach ($courses as $c): ?><option value="<?= $c['id'] ?>" <?= ($edit['course_id'] ?? '') == $c['id'] ? 'selected' : '' ?>><?= $c['title'] ?></option><?php endforeach; ?></select>
  Fee: <input name="fee" size="8" value="<?= e('fee') ?>">
  Roll: <input name="rollno" size="8" value="<?= e('rollno') ?>"><br><br>
  Phone: <input name="phone" value="<?= e('phone') ?>">
  Address: <input name="address" value="<?= e('address') ?>">
  DOB: <input type="date" name="dob" value="<?= e('dob') ?>">
  Status: <select name="status"><?php foreach (['active', 'inactive'] as $s): ?><option <?= ($edit['status'] ?? '') === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select>
  <button><?= !empty($edit['id']) ? 'Update' : 'Add' ?></button>
</form>
<table border="1" cellpadding="6" cellspacing="0">
  <tr><th>ID</th><th>Name</th><th>Course</th><th>Fee</th><th>Roll</th><th>Phone</th><th>Address</th><th>DOB</th><th>Status</th><th>Action</th></tr>
  <?php foreach ($rows as $r): ?>
  <tr><td><?= $r['id'] ?></td><td><?= htmlspecialchars($r['name']) ?></td><td><?= $r['course'] ?></td><td><?= $r['fee'] ?></td><td><?= $r['rollno'] ?></td>
    <td><?= $r['phone'] ?></td><td><?= htmlspecialchars($r['address']) ?></td><td><?= $r['dob'] ?></td><td><?= $r['status'] ?></td>
    <td><a href="?edit=<?= $r['id'] ?>">Edit</a>
      <form method="post" style="display:inline" onsubmit="return confirm('Delete?')"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button>Delete</button></form></td></tr>
  <?php endforeach; ?>
</table>
