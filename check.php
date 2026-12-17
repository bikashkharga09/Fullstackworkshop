<?php
// Add and edit use the same checks.
if (!isset($pdo)) {
    exit;
}

$title = textField($_POST, 'title');
$description = textField($_POST, 'description');
$level = textField($_POST, 'level');
$weeks = textField($_POST, 'weeks');

if ($title === '' || mb_strlen($title) > 150) {
    $errors[] = 'Enter a title of up to 150 characters.';
}
if ($description === '' || mb_strlen($description) > 500) {
    $errors[] = 'Enter a description of up to 500 characters.';
}
if (!in_array($level, ['Beginner', 'Intermediate', 'Advanced'])) {
    $errors[] = 'Choose a course level.';
}
if (filter_var($weeks, FILTER_VALIDATE_INT) === false || $weeks < 1 || $weeks > 255) {
    $errors[] = 'Weeks must be a whole number from 1 to 255.';
}

// An image is optional. Check its actual type before saving it.
$image = null;
$file = $_FILES['file'] ?? null;
$allowed = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/webp' => 'webp'
];

if ($file && $file['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['size'] > 2 * 1024 * 1024) {
        $errors[] = 'The image must be 2 MB or smaller.';
    } elseif ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'The upload failed. Choose the file again.';
    } else {
        $info = new finfo(FILEINFO_MIME_TYPE);
        $type = $info->file($file['tmp_name']);
        if (!isset($allowed[$type]) || !getimagesize($file['tmp_name'])) {
            $errors[] = 'Choose a JPG, PNG or WEBP image.';
        } elseif (!$errors) {
            $image = bin2hex(random_bytes(16)) . '.' . $allowed[$type];
            if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/uploads/' . $image)) {
                $errors[] = 'Could not save the image. Check the uploads folder.';
            }
        }
    }
}
