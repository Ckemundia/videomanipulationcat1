<?php
$uploadDir = 'uploads/';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

if (isset($_FILES['video'])) {
    $file = $_FILES['video'];
    if ($file['error'] === UPLOAD_ERR_OK) {
        $name = preg_replace('/[^A-Za-z0-9._-]/', '_', basename($file['name']));
        move_uploaded_file($file['tmp_name'], $uploadDir . $name);
    }
}
header('Location: index.php');
exit;
