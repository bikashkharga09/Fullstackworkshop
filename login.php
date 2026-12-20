<?php
require 'session_config.php';
require 'connect.php';

$username = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = textField($_POST, 'username');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT id, username, password FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $account = $stmt->fetch();

    if ($account && is_string($password) && strlen($password) <= 72
        && !str_contains($password, "\0") && password_verify($password, $account['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $account['id'];
        $_SESSION['username'] = $account['username'];
        $_SESSION['token'] = bin2hex(random_bytes(16));

        header('Location: index.php');
        exit;
    }

    $error = 'Incorrect username or password.';
}

require 'header.php';
?>
<main>
    <h1>Login</h1>

    <?php if ($error): ?>
        <p class="error" role="alert"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post" class="course-form">
        <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['token']) ?>">

        <label for="username">Username</label>
        <input type="text" id="username" name="username" maxlength="50" required
               autocomplete="username" value="<?= htmlspecialchars($username) ?>">

        <label for="password">Password</label>
        <input type="password" id="password" name="password" autocomplete="current-password" required>

        <p><button type="submit">Login</button></p>
    </form>

    <p>New to CampusNotes? <a href="register.php">Register</a></p>
</main>
</body>
</html>
