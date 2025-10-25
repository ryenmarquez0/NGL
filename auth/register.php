<?php

require_once __DIR__ . '/../inc/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $email === '' || $password === '') {
    header('Location: ../index.php?error=Please+fill+in+all+fields');
    exit;
}


$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

try {
   
    $check = $pdo->prepare('SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1');
    $check->execute([$username, $email]);

    if ($check->fetch()) {
        header('Location: ../index.php?error=Username+or+email+already+exists');
        exit;
    }


    $stmt = $pdo->prepare('INSERT INTO users (username, email, password) VALUES (?, ?, ?)');
    $stmt->execute([$username, $email, $hashedPassword]);

    header('Location: ../index.php?registered=1');
    exit;

} catch (PDOException $e) {
    header('Location: ../index.php?error=Database+error');
    exit;
}
