<?php
session_start();
if (!empty($_SESSION['id_user'])) {
    header("Location: views/dashboard.php");
    exit;
}
$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Portal Absensi Terpusat MTI Paninggahan</title>
    <style>
        body { font-family: 'Segoe UI', system-ui, sans-serif; margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #064e3b 0%, #0f4c81 60%, #1e3a8a 100%); }
        .login-card { width: 100%; max-width: 400px; background: #fff; border-radius: 16px; padding: 32px; box-shadow: 0 20px 40px rgba(0,0,0,0.25); }
        .badge { display: inline-block; background: #ecfdf5; color: #065f46; font-weight: 700; font-size: 0.75rem; padding: 4px 10px; border-radius: 999px; margin-bottom: 10px; }
        h1 { margin: 0 0 6px; font-size: 1.35rem; color: #0f172a; }
        p.sub { margin: 0 0 22px; font-size: 0.88rem; color: #64748b; }
        label { display: block; font-size: 0.85rem; font-weight: 600; color: #334155; margin-bottom: 6px; }
        input { width: 100%; box-sizing: border-box; padding: 11px 13px; border: 1px solid #cbd5e1; border-radius: 9px; font-size: 0.95rem; margin-bottom: 16px; }
        button { width: 100%; padding: 12px; background: linear-gradient(90deg, #0f4c81, #065f46); color: #fff; border: none; border-radius: 9px; font-size: 0.98rem; font-weight: 700; cursor: pointer; }
        .alert { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; padding: 10px 12px; border-radius: 8px; font-size: 0.85rem; margin-bottom: 16px; }
        .hint { margin-top: 16px; font-size: 0.78rem; color: #64748b; background: #f8fafc; padding: 10px; border-radius: 8px; }
    </style>
</head>
<body>
    <div class="login-card">
        <span class="badge">E-CAMPUS STYLE • MTI PANINGGAHAN</span>
        <h1>Portal Absensi Terpusat</h1>
        <p class="sub">Masuk menggunakan akun Administrator atau Petugas Piket.</p>
        <?php if ($error): ?>
            <div class="alert"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form action="controllers/AuthController.php" method="POST">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="contoh: admin atau piket1" required>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Masukkan password" required>
            <button type="submit">Masuk ke Portal</button>
        </form>
        <div class="hint">
            Akun uji: <b>admin</b> / <b>piket1</b> (password default: <code>password</code>)
        </div>
    </div>
</body>
</html>
