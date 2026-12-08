<?php
session_start();
require_once __DIR__ . '/../config/database.php';

function ensureAuthProfileSchema(PDO $pdo): void {
    try {
        $cols = $pdo->query("SHOW COLUMNS FROM tb_user")->fetchAll(PDO::FETCH_COLUMN);
        if (!in_array('nis_terkait', $cols, true)) {
            $pdo->exec("ALTER TABLE tb_user ADD COLUMN nis_terkait VARCHAR(15) NULL DEFAULT NULL");
        }
        if (!in_array('provider', $cols, true)) {
            $pdo->exec("ALTER TABLE tb_user ADD COLUMN provider VARCHAR(20) NOT NULL DEFAULT 'local'");
        }
        // Perluas ENUM role bila masih memakai daftar lama agar mendukung 'ortu' dan 'siswa'
        $colInfo = $pdo->query("SHOW COLUMNS FROM tb_user WHERE Field = 'role'")->fetch();
        if ($colInfo && isset($colInfo['Type']) && strpos($colInfo['Type'], 'ortu') === false) {
            $pdo->exec("ALTER TABLE tb_user MODIFY COLUMN role ENUM('admin','wali_kelas','piket','ortu','siswa') NOT NULL DEFAULT 'piket'");
        }
    } catch (Throwable $e) {
        // Abaikan jika sudah sesuai atau hak akses DDL terbatas
    }
}

ensureAuthProfileSchema($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $authAction = $_POST['auth_action'] ?? 'login';

    // A. BUAT AKUN BARU (ORTU / SISWA)
    if ($authAction === 'register') {
        $nama     = trim($_POST['nama_lengkap'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $nis      = trim($_POST['nis'] ?? '');
        $password = $_POST['password'] ?? '';
        $role     = in_array(($_POST['role'] ?? 'siswa'), ['ortu', 'siswa'], true) ? $_POST['role'] : 'siswa';

        if ($nama === '' || $username === '' || $nis === '' || strlen($password) < 6) {
            header("Location: ../index.php?tab=register&error=" . urlencode("Lengkapi nama, username, NIS, dan password minimal 6 karakter."));
            exit;
        }

        $cekSiswa = $pdo->prepare("SELECT nis, nama_siswa FROM tb_siswa WHERE nis = ?");
        $cekSiswa->execute([$nis]);
        if (!$cekSiswa->fetch()) {
            header("Location: ../index.php?tab=register&error=" . urlencode("NIS siswa tidak ditemukan di data madrasah."));
            exit;
        }

        $cekUser = $pdo->prepare("SELECT id_user FROM tb_user WHERE username = ?");
        $cekUser->execute([$username]);
        if ($cekUser->fetch()) {
            header("Location: ../index.php?tab=register&error=" . urlencode("Username sudah digunakan, silakan pilih username lain."));
            exit;
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        try {
            $ins = $pdo->prepare("INSERT INTO tb_user (username, password, nama_lengkap, role, nis_terkait, provider) VALUES (?, ?, ?, ?, ?, 'local')");
            $ins->execute([$username, $hash, $nama, $role, $nis]);
        } catch (Throwable $e) {
            $ins = $pdo->prepare("INSERT INTO tb_user (username, password, nama_lengkap, role) VALUES (?, ?, ?, 'piket')");
            $ins->execute([$username, $hash, $nama]);
        }

        header("Location: ../index.php?tab=login&success=" . urlencode("Akun {$username} berhasil dibuat. Silakan masuk."));
        exit;
    }

    // B. LUPA PASSWORD
    if ($authAction === 'forgot_password') {
        $username    = trim($_POST['username'] ?? '');
        $newPassword = $_POST['new_password'] ?? '';

        if ($username === '' || strlen($newPassword) < 6) {
            header("Location: ../index.php?tab=forgot_password&error=" . urlencode("Masukkan username dan password baru minimal 6 karakter."));
            exit;
        }

        $stmt = $pdo->prepare("SELECT id_user FROM tb_user WHERE username = ?");
        $stmt->execute([$username]);
        $target = $stmt->fetch();

        if (!$target) {
            header("Location: ../index.php?tab=forgot_password&error=" . urlencode("Username tidak ditemukan."));
            exit;
        }

        $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
        $upd = $pdo->prepare("UPDATE tb_user SET password = ? WHERE id_user = ?");
        $upd->execute([$newHash, $target['id_user']]);

        header("Location: ../index.php?tab=login&success=" . urlencode("Password untuk akun {$username} berhasil diperbarui."));
        exit;
    }

    // C. LUPA USERNAME
    if ($authAction === 'forgot_username') {
        $identifier = trim($_POST['identifier'] ?? '');
        if ($identifier === '') {
            header("Location: ../index.php?tab=forgot_username&error=" . urlencode("Masukkan nama lengkap atau NIS siswa."));
            exit;
        }

        $found = null;
        try {
            $q = $pdo->prepare("
                SELECT u.username
                FROM tb_user u
                LEFT JOIN tb_siswa s ON u.nis_terkait = s.nis
                WHERE u.nama_lengkap LIKE ? OR u.nis_terkait = ? OR s.nama_siswa LIKE ?
                LIMIT 1
            ");
            $like = '%' . $identifier . '%';
            $q->execute([$like, $identifier, $like]);
            $found = $q->fetch();
        } catch (Throwable $e) {
            $q = $pdo->prepare("SELECT username FROM tb_user WHERE nama_lengkap LIKE ? LIMIT 1");
            $q->execute(['%' . $identifier . '%']);
            $found = $q->fetch();
        }

        if (!$found) {
            header("Location: ../index.php?tab=forgot_username&error=" . urlencode("Akun tidak ditemukan berdasarkan data tersebut."));
            exit;
        }

        header("Location: ../index.php?tab=forgot_username&success=" . urlencode("Akun berhasil ditemukan.") . "&found_username=" . urlencode($found['username']));
        exit;
    }

    // D. MASUK / BUAT AKUN GOOGLE & FACEBOOK (ORTU / SISWA)
    if ($authAction === 'social_login') {
        $provider = in_array(($_POST['provider'] ?? 'google'), ['google', 'facebook'], true) ? $_POST['provider'] : 'google';
        $role     = in_array(($_POST['role'] ?? 'siswa'), ['ortu', 'siswa'], true) ? $_POST['role'] : 'siswa';

        $siswaSample = $pdo->query("SELECT nis, nama_siswa FROM tb_siswa WHERE status_aktif = 1 ORDER BY nis ASC LIMIT 1")->fetch();
        $nisTerkait  = $siswaSample['nis'] ?? '20261001';
        $namaSiswa   = $siswaSample['nama_siswa'] ?? 'Siswa MTI';
        $socialUser  = $provider . '_' . $role . '_' . $nisTerkait;
        $namaAkun    = ($role === 'ortu' ? 'Wali ' : 'Siswa ') . $namaSiswa . ' (' . ucfirst($provider) . ')';

        $stmt = $pdo->prepare("SELECT id_user, username, nama_lengkap, role FROM tb_user WHERE username = ?");
        $stmt->execute([$socialUser]);
        $existing = $stmt->fetch();

        if (!$existing) {
            $randPass = password_hash(bin2hex(random_bytes(12)), PASSWORD_DEFAULT);
            try {
                $ins = $pdo->prepare("INSERT INTO tb_user (username, password, nama_lengkap, role, nis_terkait, provider) VALUES (?, ?, ?, ?, ?, ?)");
                $ins->execute([$socialUser, $randPass, $namaAkun, $role, $nisTerkait, $provider]);
            } catch (Throwable $e) {
                $ins = $pdo->prepare("INSERT INTO tb_user (username, password, nama_lengkap, role) VALUES (?, ?, ?, 'piket')");
                $ins->execute([$socialUser, $randPass, $namaAkun]);
            }
            $stmt->execute([$socialUser]);
            $existing = $stmt->fetch();
        }

        session_regenerate_id(true);
        $_SESSION['id_user']      = $existing['id_user'];
        $_SESSION['username']     = $existing['username'];
        $_SESSION['nama_lengkap'] = $existing['nama_lengkap'];
        $_SESSION['role']         = $role;
        $_SESSION['nis_terkait']  = $nisTerkait;

        header("Location: ../views/dashboard.php");
        exit;
    }

    // E. LOGIN STANDAR (MEMPERTAHANKAN LOGIKA & VARIABEL ASLI)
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
        session_regenerate_id(true);
        $_SESSION['id_user']      = $user['id_user'];
        $_SESSION['username']     = $user['username'];
        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
        $_SESSION['role']         = $user['role'];

        try {
            $nisCol = $pdo->prepare("SELECT nis_terkait FROM tb_user WHERE id_user = ?");
            $nisCol->execute([$user['id_user']]);
            $nisVal = $nisCol->fetchColumn();
            if ($nisVal) {
                $_SESSION['nis_terkait'] = $nisVal;
            }
        } catch (Throwable $e) {
            // Abaikan jika kolom belum ada
        }

        if (password_needs_rehash($user['password'], PASSWORD_DEFAULT)) {
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            $rehashStmt = $pdo->prepare("UPDATE tb_user SET password = ? WHERE id_user = ?");
            $rehashStmt->execute([$newHash, $user['id_user']]);
        }

        header("Location: ../views/dashboard.php");
        exit;
    } else {
        header("Location: ../index.php?error=" . urlencode("Username atau password tidak valid."));
        exit;
    }
}

if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    if (session_status() === PHP_SESSION_ACTIVE) {
        $_SESSION = [];
        session_unset();
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }
        session_destroy();
    }
    header("Location: ../index.php");
    exit;
}

http_response_code(405);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Autentikasi — Portal Absensi Terpusat MTI Paninggahan</title>
    <style>
        :root {
            --emerald-dark: #064e3b;
            --emerald-main: #059669;
            --emerald-soft: #ecfdf5;
            --navy-dark: #0f4c81;
            --navy-deep: #1e3a8a;
            --slate-900: #0f172a;
            --slate-700: #334155;
            --slate-500: #64748b;
            --slate-200: #e2e8f0;
            --slate-50: #f8fafc;
        }
        *, *::before, *::after { box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            color: var(--slate-900);
            background:
                radial-gradient(circle at 15% 15%, rgba(16, 185, 129, 0.28), transparent 42%),
                radial-gradient(circle at 85% 85%, rgba(30, 58, 138, 0.45), transparent 45%),
                linear-gradient(135deg, var(--emerald-dark) 0%, var(--navy-dark) 58%, var(--navy-deep) 100%);
        }
        .status-card {
            width: 100%;
            max-width: 445px;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(12px);
            border-radius: 20px;
            padding: 32px 28px;
            box-shadow: 0 24px 50px rgba(2, 12, 27, 0.35), 0 0 0 1px rgba(255, 255, 255, 0.4);
            position: relative;
            overflow: hidden;
        }
        .status-card::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 5px;
            background: linear-gradient(90deg, var(--emerald-main), var(--navy-dark), var(--navy-deep));
        }
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--emerald-soft);
            color: var(--emerald-dark);
            border: 1px solid #a7f3d0;
            font-weight: 700;
            font-size: 0.72rem;
            padding: 4px 10px;
            border-radius: 999px;
            margin-bottom: 12px;
        }
        .badge-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--emerald-main);
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.22);
        }
        h1 { margin: 0 0 8px; font-size: 1.35rem; font-weight: 800; color: var(--slate-900); }
        p { margin: 0 0 18px; font-size: 0.9rem; color: var(--slate-500); line-height: 1.55; }
        .session-note {
            background: var(--slate-50);
            border: 1px solid var(--slate-200);
            border-radius: 10px;
            padding: 10px 12px;
            font-size: 0.82rem;
            color: var(--slate-700);
            margin-bottom: 20px;
        }
        .actions { display: flex; gap: 10px; flex-wrap: wrap; }
        .btn {
            display: inline-block;
            text-decoration: none;
            padding: 10px 16px;
            border-radius: 10px;
            font-size: 0.88rem;
            font-weight: 700;
            transition: transform 0.15s ease, filter 0.2s ease, background-color 0.2s ease;
        }
        .btn:hover { transform: translateY(-1px); filter: brightness(1.04); }
        .btn-primary {
            background: linear-gradient(90deg, var(--navy-dark), var(--emerald-main));
            color: #ffffff;
            box-shadow: 0 6px 14px rgba(15, 76, 129, 0.24);
        }
        .btn-outline {
            background: #ffffff;
            color: var(--navy-dark);
            border: 1.5px solid var(--slate-200);
        }
        .btn-outline:hover { background: var(--slate-50); }
        .meta {
            margin-top: 20px;
            padding-top: 12px;
            border-top: 1px solid var(--slate-200);
            font-size: 0.75rem;
            color: #94a3b8;
            display: flex;
            justify-content: space-between;
        }
    </style>
</head>
<body>
    <div class="status-card">
        <span class="badge"><span class="badge-dot"></span>E-CAMPUS STYLE • MTI PANINGGAHAN</span>
        <h1>Endpoint Autentikasi Portal</h1>
        <p>Halaman ini memproses permintaan masuk (<strong>POST</strong>) dan keluar sesi (<strong>logout</strong>) pada Portal Absensi Terpusat MTI Paninggahan.</p>
        <div class="session-note">
            Status sesi saat ini: <strong><?= !empty($_SESSION['id_user']) ? 'Aktif (' . htmlspecialchars((string)($_SESSION['username'] ?? ''), ENT_QUOTES, 'UTF-8') . ')' : 'Belum masuk' ?></strong>
        </div>
        <div class="actions">
            <a href="../index.php" class="btn btn-primary">Kembali ke Halaman Login</a>
            <?php if (!empty($_SESSION['id_user'])): ?>
                <a href="../views/dashboard.php" class="btn btn-outline">Buka Dashboard</a>
            <?php endif; ?>
        </div>
        <div class="meta">
            <span>AuthController</span>
            <span>MTI Paninggahan</span>
        </div>
    </div>
</body>
</html>