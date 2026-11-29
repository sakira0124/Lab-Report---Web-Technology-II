<?php
// Q48: CV upload (PDF, DOC, DOCX; max 1 MB)
$msg = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $f = $_FILES['cv'] ?? null;
    $allowedExt  = ['pdf', 'doc', 'docx'];
    $allowedMime = [
        'pdf'  => ['application/pdf'],
        'doc'  => ['application/msword', 'application/octet-stream'],
        'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip'],
    ];
    $maxSize = 1 * 1024 * 1024;   // 1 MB

    if (!$f || $f['error'] === UPLOAD_ERR_NO_FILE) {
        $msg = "Please choose a file.";
    } elseif ($f['error'] !== UPLOAD_ERR_OK) {
        $msg = "Upload error code: " . $f['error'];
    } elseif ($f['size'] > $maxSize) {
        $msg = "File too large. Maximum allowed size is 1 MB.";
    } else {
        $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
        if (!in_array($ext, $allowedExt, true)) {
            $msg = "Only PDF, DOC and DOCX files are allowed.";
        } elseif (!in_array($mime, $allowedMime[$ext], true)) {
            $msg = "File content does not match its extension ($mime).";
        } else {
            $dir = __DIR__ . "/uploads/cv/";
            if (!is_dir($dir)) mkdir($dir, 0755, true);
            $newName = uniqid('cv_', true) . "." . $ext;     // never trust the original name
            if (move_uploaded_file($f['tmp_name'], $dir . $newName))
                $msg = "<span style='color:green'>CV uploaded successfully as $newName</span>";
            else $msg = "Failed to save the file.";
        }
    }
}
?>
<h3>Upload CV</h3>
<form method="post" enctype="multipart/form-data">
  <input type="file" name="cv" accept=".pdf,.doc,.docx" required>
  <button>Upload</button>
</form>
<p><?= $msg ?></p>
