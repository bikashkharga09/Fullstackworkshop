<?php if (!isset($pdo)) { exit; } ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CampusNotes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <strong>CampusNotes</strong>
    <nav>
        <a href="index.php">Courses</a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="add.php">Add course</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
    </nav>
</header>
