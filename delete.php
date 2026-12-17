<?php
require 'connect.php';
$course = getCourse($pdo);
$error = '';

// Opening this page only shows the question.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $pdo->prepare('DELETE FROM Week4Courses WHERE id = ?');
        $stmt->execute([$course['id']]);
        removeImage($course['image']);
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'Could not delete the course.';
    }
}
require 'header.php';
?>
<main>
    <h1>Delete course</h1>
    <p>Are you sure you want to delete <strong><?= htmlspecialchars($course['title']) ?></strong>?</p>
    <p class="error"><?= htmlspecialchars($error) ?></p>
    <form method="post">
        <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['token']) ?>">
        <button type="submit">Yes, delete</button>
        <a href="index.php">Cancel</a>
    </form>
</main>
</body>
</html>
