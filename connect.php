<?php
require 'config.php';
require 'functions.php';

ini_set('display_errors', '0');
header('X-Content-Type-Options: nosniff');

try {
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log($e->getMessage());
    exit('Could not connect. Check your username and password in config.php.');
}

// Check that a submitted form came from this session.
session_start();
if (!isset($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(16));
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['token'] ?? '') !== $_SESSION['token']) {
        exit('Please reload the form and try again. Images must be under 2 MB.');
    }
}
