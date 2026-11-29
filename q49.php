<?php
// Q49: Profile image upload (PNG, JPG/JPEG; max 500 KB)
$msg = ""; $saved = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $f = $_FILES['photo'] ?? null;
    $allowed = ['png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg'];
    $maxSize = 500 * 1024;   // 500 KB

    if (!$f || $f['error'] === UPLOAD_ERR_NO_FILE) {
        $msg = "Please choose an image.";
    } elseif ($f['error'] !== UPLOAD_ERR_OK) {
        $msg = "Upload error code: " . $f['error'];
    } elseif ($f['size'] > $maxSize) {
        $msg = "Image too large. Maximum allowed size is 500 KB.";
    } else {
        $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
        if (!isset($allowed[$ext]) || $allowed[$ext] !== $mime || getimagesize($f['tmp_name']) === false) {
            $msg = "Only valid PNG and JPG/JPEG images are allowed.";
        } else {
            $dir = __DIR__ . "/uploads/profile/";
            if (!is_dir($dir)) mkdir($dir, 0755, true);
            $newName = uniqid('img_', true) . "." . $ext;
            if (move_uploaded_file($f['tmp_name'], $dir . $newName)) {
                $msg = "<span style='color:green'>Image uploaded successfully.</span>";
                $saved = "uploads/profile/$newName";
            } else $msg = "Failed to save the image.";
        }
    }
}
?>
<h3>Upload Profile Image</h3>
<form method="post" enctype="multipart/form-data">
  <input type="file" name="photo" accept=".png,.jpg,.jpeg" required>
  <button>Upload</button>
</form>
<p><?= $msg ?></p>
<?php if ($saved): ?><img src="<?= $saved ?>" width="150" alt="Profile"><?php endif; ?>
