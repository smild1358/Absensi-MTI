<?php
date_default_timezone_set('Asia/Jakarta');

$host   = getenv('DB_HOST') ?: ($_ENV['DB_HOST'] ?? 'localhost');
$dbname = getenv('DB_NAME') ?: ($_ENV['DB_NAME'] ?? 'db_absensi_mti');
$user   = getenv('DB_USER') ?: ($_ENV['DB_USER'] ?? 'root');
$pass   = getenv('DB_PASS') ?: ($_ENV['DB_PASS'] ?? '');

try {
    $dsn = "mysql:host={$host};dbname={$dbname};charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
    $pdo->exec("SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci, time_zone = '+07:00'");
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}

$isDirectAccess = isset($_SERVER['SCRIPT_FILENAME'])
    && realpath($_SERVER['SCRIPT_FILENAME']) === realpath(__FILE__);

if ($isDirectAccess):
    $serverInfo = $pdo->getAttribute(PDO::ATTR_SERVER_VERSION);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Koneksi Database — Portal Absensi Terpusat MTI Paninggahan</title>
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
            max-width: 460px;
            background: rgba(255, 255, 255, 0.98);
            border-radius: 20px;
            padding: 32px 28px;
            box-shadow: 0 24px 50px rgba(2, 12, 27, 0.35);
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
        .dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--emerald-main);
        }
        h1 { margin: 0 0 8px; font-size: 1.35rem; font-weight: 800; color: var(--slate-900); }
        p { margin: 0 0 18px; font-size: 0.9rem; color: var(--slate-500); line-height: 1.55; }
        .info-box {
            background: var(--slate-50);
            border: 1px solid var(--slate-200);
            border-radius: 12px;
            padding: 12px 14px;
            margin-bottom: 20px;
            font-size: 0.84rem;
            color: var(--slate-700);
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 5px 0;
            border-bottom: 1px dashed var(--slate-200);
        }
        .info-row:last-child { border-bottom: none; }
        .actions { display: flex; gap: 10px; flex-wrap: wrap; }
        .btn {
            display: inline-block;
            text-decoration: none;
            padding: 10px 16px;
            border-radius: 10px;
            font-size: 0.88rem;
            font-weight: 700;
        }
        .btn-primary {
            background: linear-gradient(90deg, var(--navy-dark), var(--emerald-main));
            color: #ffffff;
        }
        .btn-outline {
            background: #ffffff;
            color: var(--navy-dark);
            border: 1.5px solid var(--slate-200);
        }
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
        <span class="badge"><span class="dot"></span>E-CAMPUS STYLE • MTI PANINGGAHAN</span>
        <h1>Koneksi Database Aktif</h1>
        <p>Konfigurasi PDO MySQL untuk Portal Absensi Terpusat MTI Paninggahan berhasil terhubung.</p>
        <div class="info-box">
            <div class="info-row"><span>Host</span><strong><?= htmlspecialchars($host, ENT_QUOTES, 'UTF-8') ?></strong></div>
            <div class="info-row"><span>Database</span><strong><?= htmlspecialchars($dbname, ENT_QUOTES, 'UTF-8') ?></strong></div>
            <div class="info-row"><span>Zona Waktu</span><strong>Asia/Jakarta (+07:00)</strong></div>
            <div class="info-row"><span>Versi Server</span><strong><?= htmlspecialchars((string)$serverInfo, ENT_QUOTES, 'UTF-8') ?></strong></div>
        </div>
        <div class="actions">
            <a href="index.php" class="btn btn-primary">Ke Halaman Login</a>
            <a href="views/dashboard.php" class="btn btn-outline">Buka Dashboard</a>
        </div>
        <div class="meta">
            <span>config/database.php</span>
            <span>MTI Paninggahan</span>
        </div>
    </div>
</body>
</html>
<?php endif; ?>