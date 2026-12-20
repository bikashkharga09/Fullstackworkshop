<?php
require 'session_config.php';
require 'connect.php';

$username = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = textField($_POST, 'username');
    $password = $_POST['password'] ?? '';

    if ($username === '' || !is_string($password) || trim($password) === '') {
        $error = 'Please fill in all fields.';
    } elseif (mb_strlen($username) > 50) {
        $error = 'Use 50 characters or fewer for your username.';
    } elseif (strlen($password) > 72 || str_contains($password, "\0")) {
        $error = 'Choose another password of up to 72 bytes.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            $error = 'That username is already taken.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            try {
                $stmt = $pdo->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
                $stmt->execute([$username, $hash]);
                header('Location: login.php');
                exit;
            } catch (PDOException $e) {
                if ($e->getCode() === '23000') {
                    $error = 'That username is already taken.';
                } else {
                    error_log($e->getMessage());
                    $error = 'Could not register. Please try again.';
                }
            }
        }
    }
}

require 'header.php';
?>
<main>
    <h1>Register</h1>

    <?php if ($error): ?>
        <p class="error" role="alert"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post" class="course-form">
        <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['token']) ?>">

        <label for="username">Username</label>
        <input type="text" id="username" name="username" maxlength="50" required
               autocomplete="username" value="<?= htmlspecialchars($username) ?>">

        <label for="password">Password</label>
        <input type="password" id="password" name="password" autocomplete="new-password" required>

        <p><button type="submit">Register</button></p>
    </form>

    <p>Already have an account? <a href="login.php">Login</a></p>
</main>
</body>
</html>
