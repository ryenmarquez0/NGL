<?php
require_once __DIR__ . '/../inc/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    header('Location: ../index.php?error=Please+fill+in+all+fields');
    exit;
}

try {
    $stmt = $pdo->prepare('SELECT id, username, password FROM users WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        
        if ($user['username'] === 'admin') {
            header('Location: ../admin.php');
        } else {
            header('Location: ../wall.php');
        }
        exit;

    } else {
        header('Location: ../index.php?error=Invalid+username+or+password');
        exit;
    }

} catch (PDOException $e) {
    header('Location: ../index.php?error=Database+error');
    exit;
}
