<?php
session_start();
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        header("Location: ../index.php?error=" . urlencode("Username dan password wajib diisi."));
        exit;
    }

    $stmt = $pdo->prepare("SELECT id_user, username, password, nama_lengkap, role FROM tb_user WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['id_user']      = $user['id_user'];
        $_SESSION['username']     = $user['username'];
        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
        $_SESSION['role']         = $user['role'];

        header("Location: ../views/dashboard.php");
        exit;
    } else {
        header("Location: ../index.php?error=" . urlencode("Username atau password tidak valid."));
        exit;
    }
}

if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_unset();
    session_destroy();
    header("Location: ../index.php");
    exit;
}
