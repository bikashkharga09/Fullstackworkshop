<?php
// Read one text field from a form or from the address bar.
function textField($fields, $name) {
    $value = $fields[$name] ?? '';
    return is_string($value) ? trim($value) : '';
}

// Edit and delete both need one course.
function getCourse($pdo) {
    $id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
    if ($id === false || $id < 1) {
        header('Location: index.php');
        exit;
    }

    $stmt = $pdo->prepare('SELECT * FROM Week4Courses WHERE id = ?');
    $stmt->execute([$id]);
    $course = $stmt->fetch();
    if (!$course) {
        exit('Record not found.');
    }
    return $course;
}

function removeImage($name) {
    if ($name) {
        $path = __DIR__ . '/uploads/' . basename($name);
        if (is_file($path)) {
            unlink($path);
        }
    }
}
