<?php
// Q54 (part 1): CRUD for courses
require 'db.php';
$errors = []; $msg = ""; $edit = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action']; $id = (int)($_POST['id'] ?? 0);
    if ($action === 'delete') {
        try {
            $pdo->prepare("DELETE FROM courses WHERE id = ?")->execute([$id]); $msg = "Course deleted.";
        } catch (PDOException $e) { $errors[] = "Cannot delete: students are enrolled in this course."; }
    } else {
        $title = trim($_POST['title']); $dur = trim($_POST['duration']); $status = $_POST['status'];
        if (strlen($title) < 2) $errors[] = "Title is required (min 2 characters).";
        if ($dur === '') $errors[] = "Duration is required.";
        if (!in_array($status, ['active', 'inactive'], true)) $errors[] = "Invalid status.";
        if (!$errors) {
            if ($action === 'add') { $pdo->prepare("INSERT INTO courses (title,duration,status) VALUES (?,?,?)")->execute([$title, $dur, $status]); $msg = "Course added."; }
            else { $pdo->prepare("UPDATE courses SET title=?, duration=?, status=? WHERE id=?")->execute([$title, $dur, $status, $id]); $msg = "Course updated."; }
        } else $edit = ['id' => $id, 'title' => $title, 'duration' => $dur, 'status' => $status];
    }
}
if (isset($_GET['edit'])) { $st = $pdo->prepare("SELECT * FROM courses WHERE id=?"); $st->execute([(int)$_GET['edit']]); $edit = $st->fetch(); }
$rows = $pdo->query("SELECT * FROM courses ORDER BY id")->fetchAll();
?>
<h3>Courses</h3> <a href="q54_students.php">Go to Students</a>
<p style="color:green"><?= $msg ?></p>
<?php foreach ($errors as $e) echo "<p style='color:red'>$e</p>"; ?>
<form method="post">
  <input type="hidden" name="action" value="<?= !empty($edit['id']) ? 'update' : 'add' ?>">
  <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">
  Title: <input name="title" value="<?= htmlspecialchars($edit['title'] ?? '') ?>">
  Duration: <input name="duration" value="<?= htmlspecialchars($edit['duration'] ?? '') ?>">
  Status: <select name="status"><?php foreach (['active', 'inactive'] as $s): ?><option <?= ($edit['status'] ?? '') === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select>
  <button><?= !empty($edit['id']) ? 'Update' : 'Add' ?></button>
</form>
<table border="1" cellpadding="6" cellspacing="0">
  <tr><th>ID</th><th>Title</th><th>Duration</th><th>Status</th><th>Action</th></tr>
  <?php foreach ($rows as $r): ?>
  <tr><td><?= $r['id'] ?></td><td><?= htmlspecialchars($r['title']) ?></td><td><?= htmlspecialchars($r['duration']) ?></td><td><?= $r['status'] ?></td>
    <td><a href="?edit=<?= $r['id'] ?>">Edit</a>
      <form method="post" style="display:inline" onsubmit="return confirm('Delete?')"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button>Delete</button></form></td></tr>
  <?php endforeach; ?>
</table>
