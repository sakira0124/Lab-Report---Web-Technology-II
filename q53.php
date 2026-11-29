<?php
// Q53: CRUD with validation + image upload on student_records
require 'db.php';
$errors = []; $msg = ""; $edit = null; $user = 'admin';

function saveImage($f, &$errors) {
    if ($f['error'] === UPLOAD_ERR_NO_FILE) return null;
    $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    if ($f['error'] !== UPLOAD_ERR_OK || $f['size'] > 500 * 1024 || !in_array($ext, ['jpg', 'jpeg', 'png'], true)
        || getimagesize($f['tmp_name']) === false) {
        $errors[] = "Image must be a valid JPG/PNG up to 500 KB."; return null;
    }
    $dir = __DIR__ . "/uploads/"; if (!is_dir($dir)) mkdir($dir, 0755, true);
    $name = uniqid('s_', true) . ".$ext";
    move_uploaded_file($f['tmp_name'], $dir . $name);
    return $name;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];
    $id = (int)($_POST['id'] ?? 0);
    if ($action === 'delete') {
        $pdo->prepare("DELETE FROM student_records WHERE id = ?")->execute([$id]);
        $msg = "Record deleted.";
    } else {
        $name = trim($_POST['name']); $rank = $_POST['rank']; $status = $_POST['status'];
        if (!preg_match('/^[A-Za-z ]{3,100}$/', $name)) $errors[] = "Name must be 3-100 letters.";
        if (!ctype_digit($rank) || $rank < 1) $errors[] = "Rank must be a positive whole number.";
        if (!in_array($status, ['active', 'inactive'], true)) $errors[] = "Invalid status.";
        $img = saveImage($_FILES['image'], $errors);
        if (!$errors) {
            if ($action === 'add') {
                $pdo->prepare("INSERT INTO student_records (name, `rank`, status, image, created_by, updated_by) VALUES (?,?,?,?,?,?)")
                    ->execute([$name, $rank, $status, $img, $user, $user]);
                $msg = "Record added.";
            } else {   // update
                if ($img) $pdo->prepare("UPDATE student_records SET name=?, `rank`=?, status=?, image=?, updated_by=? WHERE id=?")
                               ->execute([$name, $rank, $status, $img, $user, $id]);
                else      $pdo->prepare("UPDATE student_records SET name=?, `rank`=?, status=?, updated_by=? WHERE id=?")
                               ->execute([$name, $rank, $status, $user, $id]);
                $msg = "Record updated.";
            }
        } else { $edit = ['id' => $id, 'name' => $name, 'rank' => $rank, 'status' => $status]; }
    }
}
if (isset($_GET['edit'])) {
    $st = $pdo->prepare("SELECT * FROM student_records WHERE id = ?"); $st->execute([(int)$_GET['edit']]); $edit = $st->fetch();
}
$rows = $pdo->query("SELECT * FROM student_records ORDER BY `rank`")->fetchAll();
?>
<h3>Student Records (MySQL CRUD)</h3>
<p style="color:green"><?= $msg ?></p>
<?php foreach ($errors as $e) echo "<p style='color:red'>$e</p>"; ?>
<form method="post" enctype="multipart/form-data">
  <input type="hidden" name="action" value="<?= !empty($edit['id']) ? 'update' : 'add' ?>">
  <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">
  Name: <input name="name" value="<?= htmlspecialchars($edit['name'] ?? '') ?>">
  Rank: <input name="rank" size="4" value="<?= $edit['rank'] ?? '' ?>">
  Status: <select name="status">
    <?php foreach (['active', 'inactive'] as $s): ?><option <?= ($edit['status'] ?? '') === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?>
  </select>
  Image: <input type="file" name="image">
  <button><?= !empty($edit['id']) ? 'Update' : 'Add' ?></button>
</form>
<table border="1" cellpadding="6" cellspacing="0">
  <tr><th>ID</th><th>Name</th><th>Rank</th><th>Status</th><th>Image</th><th>Created</th><th>Updated by</th><th>Action</th></tr>
  <?php foreach ($rows as $r): ?>
  <tr>
    <td><?= $r['id'] ?></td><td><?= htmlspecialchars($r['name']) ?></td><td><?= $r['rank'] ?></td><td><?= $r['status'] ?></td>
    <td><?= $r['image'] ? "<img src='uploads/{$r['image']}' width='50'>" : '-' ?></td>
    <td><?= $r['created_at'] ?></td><td><?= $r['updated_by'] ?></td>
    <td><a href="?edit=<?= $r['id'] ?>">Edit</a>
      <form method="post" style="display:inline" onsubmit="return confirm('Delete?')">
        <input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button>Delete</button>
      </form></td>
  </tr>
  <?php endforeach; ?>
</table>
