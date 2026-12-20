<?php
require 'auth_check.php';
require 'connect.php';

$title = '';
$description = '';
$level = 'Beginner';
$weeks = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require 'check.php';

    if (!$errors) {
        try {
            $stmt = $pdo->prepare('INSERT INTO Week4Courses
                (title, description, course_level, weeks, image)
                VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$title, $description, $level, $weeks, $image]);

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            removeImage($image);
            error_log($e->getMessage());
            $errors[] = 'Could not add the course.';
        }
    }
}

$heading = 'Add course';
$button = 'Add course';
require 'form.php';
