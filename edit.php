<?php
require 'connect.php';

$course = getCourse($pdo);
$title = $course['title'];
$description = $course['description'];
$level = $course['course_level'];
$weeks = $course['weeks'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require 'check.php';

    if (!$errors) {
        try {
            // COALESCE keeps the old image if the new image is null.
            $stmt = $pdo->prepare('UPDATE Week4Courses
                SET title = ?, description = ?, course_level = ?, weeks = ?,
                    image = COALESCE(?, image)
                WHERE id = ?');
            $stmt->execute([$title, $description, $level, $weeks, $image, $course['id']]);

            if ($image !== null) {
                removeImage($course['image']);
            }
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            removeImage($image);
            error_log($e->getMessage());
            $errors[] = 'Could not update the course.';
        }
    }
}

$heading = 'Edit course';
$button = 'Save changes';
require 'form.php';
