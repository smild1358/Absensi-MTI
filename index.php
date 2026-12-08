<?php
session_start();
if (!empty($_SESSION['id_user'])) {
    header("Location: views/dashboard.php");
    exit;
}
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

$error = $_GET['error'] ?? '';
$success = $_GET['success'] ?? '';
$foundUsername = $_GET['found_username'] ?? '';
$activeTab = $_GET['tab'] ?? 'login';
if (!in_array($activeTab, ['login', 'register', 'forgot_password', 'forgot_username'], true)) {
    $activeTab = 'login';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Portal Absensi Terpusat MTI Paninggahan</title>
    <style>
        :root {
            --emerald-dark: #064e3b;
            --emerald-main: #059669;
            --emerald-light: #10b981;
            --emerald-soft: #ecfdf5;
            --navy-dark: #0f4c81;
            --navy-deep: #1e3a8a;
            --slate-900: #0f172a;
            --slate-700: #334155;
            --slate-500: #64748b;
            --slate-300: #cbd5e1;
            --slate-200: #e2e8f0;
            --slate-100: #f1f5f9;
            --slate-50: #f8fafc;
            --danger-bg: #fef2f2;
            --danger-border: #fecaca;
            --danger-text: #b91c1c;
        }
        *, *::before, *::after { box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
            margin: 0;
            min-height: 100vh;
            color: var(--slate-900);
            background: var(--slate-50);
        }

        /* Sekat 2 Kolom Penuh Tepi-ke-Tepi (Full-Bleed Split Layout) */
        .split-page {
            min-height: 100vh;
            width: 100%;
            display: grid;
            grid-template-columns: 0.96fr 1.04fr;
        }

        /* Kolom Kiri: Profil Lembaga, Logo, Headline & Ringkasan Modul MTI Paninggahan */
        .left-brand-pane {
            background:
                radial-gradient(circle at 18% 18%, rgba(16, 185, 129, 0.26), transparent 44%),
                radial-gradient(circle at 86% 84%, rgba(30, 58, 138, 0.45), transparent 48%),
                linear-gradient(150deg, var(--emerald-dark) 0%, var(--navy-dark) 60%, var(--navy-deep) 100%);
            color: #ffffff;
            padding: 32px 42px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 24px;
            position: relative;
            overflow: hidden;
        }
        .left-brand-pane::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.035) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.035) 1px, transparent 1px);
            background-size: 32px 32px;
            pointer-events: none;
        }
        .left-brand-pane > * { position: relative; z-index: 1; }
        .brand-header { display: flex; align-items: center; gap: 13px; }
        .brand-logo-box {
            width: 48px; height: 48px; border-radius: 13px;
            background: rgba(255, 255, 255, 0.14); border: 1px solid rgba(255, 255, 255, 0.28);
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
            box-shadow: 0 8px 18px rgba(2, 12, 27, 0.24);
        }
        .brand-title-wrap { line-height: 1.25; }
        .brand-name { font-size: 1.04rem; font-weight: 800; }
        .brand-kicker {
            font-size: 0.68rem; font-weight: 700; letter-spacing: 0.85px;
            text-transform: uppercase; color: #a7f3d0; margin-top: 2px;
        }
        .hero-pill {
            display: inline-flex; align-items: center; gap: 6px;
            background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.22);
            color: #ecfdf5; font-size: 0.7rem; font-weight: 700; letter-spacing: 0.75px;
            text-transform: uppercase; padding: 5px 11px; border-radius: 6px; margin-bottom: 12px;
        }
        .hero-headline {
            margin: 0 0 12px; font-size: clamp(1.85rem, 2.9vw, 2.6rem);
            font-weight: 800; line-height: 1.12; letter-spacing: -0.025em;
        }
        .hero-headline span { color: #6ee7b7; }
        .hero-desc {
            margin: 0; max-width: 490px; font-size: 0.9rem; line-height: 1.6;
            color: rgba(255, 255, 255, 0.86);
        }
        .module-box {
            background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 14px; padding: 15px 17px;
        }
        .module-box-head {
            display: flex; justify-content: space-between; align-items: center;
            font-size: 0.7rem; font-weight: 700; letter-spacing: 0.8px;
            text-transform: uppercase; color: rgba(255, 255, 255, 0.78); margin-bottom: 10px;
        }
        .status-aktif { color: #6ee7b7; }
        .module-item {
            padding: 9px 12px; border-radius: 10px;
            background: rgba(255, 255, 255, 0.06); border: 1px solid rgba(255, 255, 255, 0.11);
            margin-bottom: 8px;
        }
        .module-item:last-child { margin-bottom: 0; }
        .module-item strong { display: block; font-size: 0.83rem; font-weight: 700; color: #fde68a; }
        .module-item span { display: block; font-size: 0.78rem; color: rgba(255, 255, 255, 0.82); margin-top: 2px; line-height: 1.45; }
        .left-footer {
            display: flex; justify-content: space-between; align-items: center; gap: 12px;
            flex-wrap: wrap; font-size: 0.75rem; color: rgba(255, 255, 255, 0.72);
            border-top: 1px solid rgba(255, 255, 255, 0.14); padding-top: 12px;
        }

        /* Kolom Kanan: Bar Navigasi Atas + Tab Masuk/Buat Akun/Lupa & OAuth Ortu/Siswa */
        .right-form-pane {
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
            padding: 24px 42px 26px;
            display: flex; flex-direction: column; justify-content: space-between;
            position: relative;
        }
        .right-form-pane::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--emerald-main), var(--navy-dark), var(--navy-deep));
        }
        .top-utility-bar {
            display: flex; justify-content: space-between; align-items: center;
            gap: 10px; flex-wrap: wrap; font-size: 0.8rem; color: var(--slate-500);
        }
        .top-utility-bar a {
            display: inline-flex; align-items: center; gap: 6px;
            color: var(--slate-700); text-decoration: none; font-weight: 700;
            padding: 6px 12px; border-radius: 9px; background: #ffffff;
            border: 1px solid var(--slate-200);
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
            transition: all 0.16s ease;
        }
        .top-utility-bar a:hover {
            color: var(--navy-dark); border-color: var(--emerald-main);
            background: var(--emerald-soft); transform: translateY(-1px);
        }
        .top-utility-bar a:focus-visible { outline: 2px solid var(--navy-dark); outline-offset: 2px; }
        .nav-ico { width: 14px; height: 14px; flex-shrink: 0; }

        .form-center-wrap { width: 100%; max-width: 445px; margin: 14px auto; }
        .role-kicker {
            display: inline-flex; align-items: center; gap: 6px;
            font-size: 0.72rem; font-weight: 800; letter-spacing: 0.7px;
            text-transform: uppercase; color: var(--emerald-main); margin-bottom: 5px;
        }
        h1 { margin: 0 0 5px; font-size: 1.62rem; font-weight: 800; letter-spacing: -0.02em; color: var(--slate-900); }
        p.sub { margin: 0 0 15px; font-size: 0.88rem; line-height: 1.5; color: var(--slate-500); }
        .mode-tabs {
            display: grid; grid-template-columns: repeat(4, 1fr); gap: 6px;
            background: var(--slate-100); padding: 5px; border-radius: 10px;
            border: 1px solid var(--slate-200); margin-bottom: 16px;
        }
        .mode-tab {
            border: none; background: transparent; color: var(--slate-700);
            font-size: 0.76rem; font-weight: 700; padding: 8px 6px;
            border-radius: 7px; cursor: pointer; transition: all 0.16s ease;
        }
        .mode-tab:hover { color: var(--navy-dark); background: rgba(255, 255, 255, 0.7); }
        .mode-tab.active { background: #ffffff; color: var(--navy-dark); box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08); }
        .mode-tab:focus-visible { outline: 2px solid var(--navy-dark); outline-offset: 1px; }
        .panel-view { display: none; }
        .panel-view.active { display: block; }
        .alert {
            background: var(--danger-bg); color: var(--danger-text);
            border: 1px solid var(--danger-border); border-left: 4px solid var(--danger-text);
            padding: 10px 13px; border-radius: 10px; font-size: 0.84rem; font-weight: 500;
            margin-bottom: 14px; overflow-wrap: anywhere;
        }
        .alert-ok {
            background: var(--emerald-soft); color: var(--emerald-dark);
            border: 1px solid #a7f3d0; border-left: 4px solid var(--emerald-main);
            padding: 10px 13px; border-radius: 10px; font-size: 0.84rem; font-weight: 600;
            margin-bottom: 14px; overflow-wrap: anywhere;
        }
        .form-group { margin-bottom: 13px; }
        label {
            display: block; font-size: 0.75rem; font-weight: 700;
            letter-spacing: 0.45px; text-transform: uppercase; color: var(--slate-700); margin-bottom: 6px;
        }
        .input-wrap { position: relative; display: flex; align-items: center; }
        input, select {
            width: 100%; padding: 10.5px 13px; border: 1.5px solid var(--slate-300); border-radius: 10px;
            font-size: 0.92rem; font-family: inherit; color: var(--slate-900); background: #ffffff;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
        }
        input.has-toggle { padding-right: 78px; }
        input:focus, select:focus { outline: none; background: #ffffff; border-color: var(--navy-dark); box-shadow: 0 0 0 4px rgba(15, 76, 129, 0.12); }
        .toggle-pw {
            position: absolute; right: 8px; background: transparent; border: none; color: var(--navy-dark);
            font-size: 0.76rem; font-weight: 700; padding: 5px 8px; border-radius: 7px; cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease;
        }
        .toggle-pw:hover { background: var(--slate-200); color: var(--navy-deep); }
        .toggle-pw:focus-visible { outline: 2px solid var(--navy-dark); outline-offset: 1px; }
        .helper-links {
            display: flex; justify-content: space-between; align-items: center;
            gap: 10px; flex-wrap: wrap; margin: 2px 0 14px; font-size: 0.78rem;
        }
        .link-btn {
            background: none; border: none; padding: 0; color: var(--navy-dark);
            font-weight: 700; font-size: inherit; cursor: pointer; text-decoration: underline; text-underline-offset: 2px;
        }
        .link-btn:hover { color: var(--emerald-main); }
        button[type="submit"] {
            width: 100%; padding: 12px 16px;
            background: linear-gradient(90deg, var(--navy-dark) 0%, var(--emerald-main) 100%);
            color: #ffffff; border: none; border-radius: 10px; font-size: 0.94rem; font-weight: 700; cursor: pointer;
            box-shadow: 0 8px 18px rgba(15, 76, 129, 0.24);
            transition: transform 0.15s ease, box-shadow 0.2s ease, filter 0.2s ease, opacity 0.2s ease;
        }
        button[type="submit"]:hover:not(:disabled) { transform: translateY(-1px); filter: brightness(1.05); }
        button[type="submit"]:active:not(:disabled) { transform: translateY(0); }
        button[type="submit"]:focus-visible { outline: 3px solid rgba(15, 76, 129, 0.35); outline-offset: 2px; }
        button[type="submit"]:disabled { opacity: 0.8; cursor: wait; }
        .social-divider {
            display: flex; align-items: center; gap: 10px; margin: 15px 0 11px;
            font-size: 0.72rem; font-weight: 700; color: var(--slate-500);
        }
        .social-divider::before, .social-divider::after { content: ""; flex: 1; height: 1px; background: var(--slate-200); }
        .social-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .social-btn {
            width: 100%; padding: 9px 12px; border-radius: 10px; border: 1.5px solid var(--slate-300);
            background: #ffffff; color: var(--slate-900); font-size: 0.8rem; font-weight: 700; cursor: pointer;
            display: inline-flex; align-items: center; justify-content: center; gap: 7px;
            transition: background-color 0.15s ease, border-color 0.15s ease, transform 0.15s ease;
        }
        .social-btn:hover { background: var(--slate-50); border-color: var(--navy-dark); transform: translateY(-1px); }
        .social-btn:focus-visible { outline: 2px solid var(--navy-dark); outline-offset: 2px; }
        .social-btn.fb { background: #eff6ff; border-color: #93c5fd; color: #1e3a8a; }
        .social-btn.fb:hover { background: #dbeafe; border-color: #1d4ed8; }
        .hint {
            margin-top: 15px; font-size: 0.78rem; line-height: 1.55; color: var(--slate-500);
            background: #ffffff; border: 1px dashed var(--slate-300); padding: 10px 12px; border-radius: 10px;
        }
        .hint code { background: var(--slate-200); color: var(--navy-dark); padding: 2px 6px; border-radius: 5px; font-weight: 600; }
        .right-footer {
            display: flex; justify-content: space-between; align-items: center; gap: 12px;
            flex-wrap: wrap; font-size: 0.74rem; color: #94a3b8; border-top: 1px solid var(--slate-200); padding-top: 10px;
        }
        @media (max-width: 900px) {
            .split-page { grid-template-columns: 1fr; }
            .left-brand-pane { padding: 28px 24px; }
            .right-form-pane { padding: 22px 24px 24px; }
        }
        @media (max-width: 480px) {
            .mode-tabs { grid-template-columns: repeat(2, 1fr); }
            .social-grid { grid-template-columns: 1fr; }
            h1 { font-size: 1.38rem; }
        }
    </style>
</head>
<body>
    <div class="split-page">
        <aside class="left-brand-pane">
            <div>
                <div class="brand-header">
                    <div class="brand-logo-box" aria-hidden="true">
                        <svg width="28" height="28" viewBox="0 0 32 32" fill="none">
                            <path d="M16 3L27 8V16.5C27 23.4 22.3 28.4 16 30C9.7 28.4 5 23.4 5 16.5V8L16 3Z" fill="rgba(255,255,255,0.18)" stroke="#ffffff" stroke-width="2"/>
                            <path d="M10.5 16.5L14.2 20.2L22 12.2" stroke="#6ee7b7" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div class="brand-title-wrap">
                        <div class="brand-name">MTI Paninggahan</div>
                        <div class="brand-kicker">E-Campus Attendance Workspace</div>
                    </div>
                </div>
            </div>

            <div>
                <div class="hero-pill">Madrasah Tarbiyah Islamiyah Paninggahan</div>
                <h2 class="hero-headline">Setiap hadir.<br>Setiap rekap.<br><span>Lebih terarah.</span></h2>
                <p class="hero-desc">
                    <strong>Madrasah Tarbiyah Islamiyah Paninggahan</strong> menyelenggarakan pendidikan Islam terpadu di Jorong Subarang, Nagari Paninggahan, Kec. Junjung Sirih, Kab. Solok, Sumatera Barat.
                </p>

                <div class="module-box" style="margin-top: 20px;">
                    <div class="module-box-head">
                        <span>Profil &amp; Ringkasan Modul Sistem</span>
                        <span class="status-aktif">&bull; AKTIF</span>
                    </div>
                    <div class="module-item">
                        <strong>Lokasi &amp; Identitas</strong>
                        <span>Jorong Subarang, Nagari Paninggahan, Kec. Junjung Sirih, Kab. Solok, Sumatera Barat</span>
                    </div>
                    <div class="module-item">
                        <strong>Layanan Portal Terpusat</strong>
                        <span>Pemindaian QR Kartu Pelajar, rekap kehadiran real-time, cetak kartu mandiri bila hilang/rusak, &amp; laporan siswa/ortu</span>
                    </div>
                    <div class="module-item">
                        <strong>Akses Berbasis Peran</strong>
                        <span>Administrator penuh &bull; Guru Piket / Mapel operasional &bull; Siswa &amp; Orang Tua (Read-Only + Unduh Lampiran)</span>
                    </div>
                </div>
            </div>

            <div class="left-footer">
                <span>&copy; 2026 MTI Paninggahan</span>
                <span>QR Attendance System</span>
            </div>
        </aside>

        <main class="right-form-pane">
            <!-- Tautan publik aman: mengarah ke beranda.php & direktori_civitas.php (bukan dashboard/rekap absen) -->
            <div class="top-utility-bar">
                <a href="beranda.php" title="Buka halaman Beranda & Profil Resmi MTI Paninggahan">
                    <svg class="nav-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <path d="M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-9.5z"/>
                    </svg>
                    <span>Beranda &amp; Katalog Sekolah</span>
                </a>
                <a href="direktori_civitas.php" title="Buka Direktori Folder Tingkatan, Kelas & Jabatan Civitas">
                    <svg class="nav-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7z"/>
                    </svg>
                    <span>Direktori Tingkatan &amp; Jabatan</span>
                </a>
            </div>

            <div class="form-center-wrap">
                <div class="role-kicker">E-Campus Style &bull; QR Attendance</div>
                <h1>Portal Absensi Terpusat</h1>
                <p class="sub">Masuk menggunakan akun Administrator, Petugas Piket, atau akun Ortu/Siswa.</p>

                <div class="mode-tabs" role="tablist" aria-label="Pilihan Akses Akun">
                    <button type="button" class="mode-tab <?= $activeTab === 'login' ? 'active' : '' ?>" data-tab="login" role="tab" aria-selected="<?= $activeTab === 'login' ? 'true' : 'false' ?>">Masuk</button>
                    <button type="button" class="mode-tab <?= $activeTab === 'register' ? 'active' : '' ?>" data-tab="register" role="tab" aria-selected="<?= $activeTab === 'register' ? 'true' : 'false' ?>">Buat Akun</button>
                    <button type="button" class="mode-tab <?= $activeTab === 'forgot_password' ? 'active' : '' ?>" data-tab="forgot_password" role="tab" aria-selected="<?= $activeTab === 'forgot_password' ? 'true' : 'false' ?>">Lupa Password</button>
                    <button type="button" class="mode-tab <?= $activeTab === 'forgot_username' ? 'active' : '' ?>" data-tab="forgot_username" role="tab" aria-selected="<?= $activeTab === 'forgot_username' ? 'true' : 'false' ?>">Lupa Username</button>
                </div>

                <?php if ($error): ?>
                    <div class="alert" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="alert-ok" role="status">
                        <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>
                        <?php if ($foundUsername !== ''): ?>
                            <div style="margin-top: 6px;">Username ditemukan: <code><?= htmlspecialchars($foundUsername, ENT_QUOTES, 'UTF-8') ?></code></div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <div class="panel-view <?= $activeTab === 'login' ? 'active' : '' ?>" id="panel-login" role="tabpanel">
                    <form id="loginForm" action="controllers/AuthController.php" method="POST" novalidate>
                        <input type="hidden" name="auth_action" value="login">
                        <div class="form-group">
                            <label for="username">Username</label>
                            <div class="input-wrap">
                                <input type="text" id="username" name="username" placeholder="contoh: admin, piket1, atau nis siswa" autocomplete="username" autofocus required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="password">Password</label>
                            <div class="input-wrap">
                                <input type="password" id="password" name="password" class="has-toggle" placeholder="Masukkan password" autocomplete="current-password" required>
                                <button type="button" class="toggle-pw" id="togglePwBtn" aria-pressed="false">Lihat</button>
                            </div>
                        </div>
                        <div class="helper-links">
                            <button type="button" class="link-btn" data-jump="forgot_username">Lupa Username?</button>
                            <button type="button" class="link-btn" data-jump="forgot_password">Lupa Password?</button>
                            <button type="button" class="link-btn" data-jump="register">Buat Akun Baru</button>
                        </div>
                        <button type="submit" id="submitBtn" data-loading-text="Memverifikasi...">Masuk ke Portal &rarr;</button>
                    </form>
                </div>

                <div class="panel-view <?= $activeTab === 'register' ? 'active' : '' ?>" id="panel-register" role="tabpanel">
                    <form id="registerForm" action="controllers/AuthController.php" method="POST" novalidate>
                        <input type="hidden" name="auth_action" value="register">
                        <div class="form-group">
                            <label for="reg_nama">Nama Lengkap</label>
                            <input type="text" id="reg_nama" name="nama_lengkap" placeholder="Nama lengkap Siswa / Orang Tua" required>
                        </div>
                        <div class="form-group">
                            <label for="reg_username">Username Akun</label>
                            <input type="text" id="reg_username" name="username" placeholder="contoh: ortu_20261001 atau siswa_20261001" required>
                        </div>
                        <div class="form-group">
                            <label for="reg_nis">NIS Siswa Terkait (untuk lampiran Kartu &amp; Absensi)</label>
                            <input type="text" id="reg_nis" name="nis" placeholder="contoh: 20261001" required>
                        </div>
                        <div class="form-group">
                            <label for="reg_role">Jenis Akun</label>
                            <select id="reg_role" name="role">
                                <option value="siswa">Siswa (Lihat &amp; Unduh Lampiran)</option>
                                <option value="ortu">Orang Tua / Wali (Lihat &amp; Unduh Lampiran)</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="reg_password">Password Baru</label>
                            <input type="password" id="reg_password" name="password" placeholder="Minimal 6 karakter" required>
                        </div>
                        <button type="submit" id="registerSubmitBtn" data-loading-text="Mendaftarkan akun...">Buat Akun Ortu / Siswa</button>
                    </form>
                </div>

                <div class="panel-view <?= $activeTab === 'forgot_password' ? 'active' : '' ?>" id="panel-forgot_password" role="tabpanel">
                    <form id="forgotPwForm" action="controllers/AuthController.php" method="POST" novalidate>
                        <input type="hidden" name="auth_action" value="forgot_password">
                        <div class="form-group">
                            <label for="fp_username">Username Akun</label>
                            <input type="text" id="fp_username" name="username" placeholder="Masukkan username akun Anda" required>
                        </div>
                        <div class="form-group">
                            <label for="fp_new_password">Password Baru</label>
                            <input type="password" id="fp_new_password" name="new_password" placeholder="Masukkan password baru" required>
                        </div>
                        <button type="submit" id="forgotPwBtn" data-loading-text="Menyimpan password...">Reset Password</button>
                    </form>
                </div>

                <div class="panel-view <?= $activeTab === 'forgot_username' ? 'active' : '' ?>" id="panel-forgot_username" role="tabpanel">
                    <form id="forgotUserForm" action="controllers/AuthController.php" method="POST" novalidate>
                        <input type="hidden" name="auth_action" value="forgot_username">
                        <div class="form-group">
                            <label for="fu_nama">Nama Lengkap atau NIS Siswa</label>
                            <input type="text" id="fu_nama" name="identifier" placeholder="contoh: Muhammad Zaki atau 20261001" required>
                        </div>
                        <button type="submit" id="forgotUserBtn" data-loading-text="Mencari username...">Cari Username</button>
                    </form>
                </div>

                <div class="social-divider">MASUK / BUAT AKUN ORTU &amp; SISWA</div>
                <div class="social-grid">
                    <form action="controllers/AuthController.php" method="POST" style="margin:0;">
                        <input type="hidden" name="auth_action" value="social_login">
                        <input type="hidden" name="provider" value="google">
                        <input type="hidden" name="role" value="siswa">
                        <button type="submit" class="social-btn" title="Masuk atau Buat Akun Google sebagai Ortu/Siswa">
                            <svg class="nav-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8"/>
                            </svg>
                            <span>Google (Ortu/Siswa)</span>
                        </button>
                    </form>
                    <form action="controllers/AuthController.php" method="POST" style="margin:0;">
                        <input type="hidden" name="auth_action" value="social_login">
                        <input type="hidden" name="provider" value="facebook">
                        <input type="hidden" name="role" value="ortu">
                        <button type="submit" class="social-btn fb" title="Masuk atau Buat Akun Facebook sebagai Ortu/Siswa">
                            <svg class="nav-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                <rect x="4" y="4" width="16" height="16" rx="4"/><path d="M13 20v-7h2.5l.5-3H13V8.5c0-.9.3-1.5 1.6-1.5H16V4.2c-.3 0-1.2-.2-2.2-.2-2.2 0-3.8 1.3-3.8 3.9V10H7.5v3H10v7"/>
                            </svg>
                            <span>Facebook (Ortu/Siswa)</span>
                        </button>
                    </form>
                </div>

                <div class="hint">
                    Akun uji: <b>admin</b> / <b>piket1</b> (password default: <code>password</code>) &bull; Ortu/Siswa: <code>ortu_20261001</code> / <code>siswa_20261001</code>
                </div>
            </div>

            <div class="right-footer">
                <span>MTI Paninggahan</span>
                <span>E-Campus Attendance System</span>
            </div>
        </main>
    </div>

    <script>
        (function () {
            const tabs = document.querySelectorAll('.mode-tab');
            const panels = document.querySelectorAll('.panel-view');
            const jumpButtons = document.querySelectorAll('[data-jump]');

            function switchTab(tabName) {
                tabs.forEach(t => {
                    const isActive = t.getAttribute('data-tab') === tabName;
                    t.classList.toggle('active', isActive);
                    t.setAttribute('aria-selected', isActive ? 'true' : 'false');
                });
                panels.forEach(p => p.classList.toggle('active', p.id === 'panel-' + tabName));
            }

            tabs.forEach(tab => tab.addEventListener('click', () => switchTab(tab.getAttribute('data-tab'))));
            jumpButtons.forEach(btn => btn.addEventListener('click', () => switchTab(btn.getAttribute('data-jump'))));

            const pwInput = document.getElementById('password');
            const toggleBtn = document.getElementById('togglePwBtn');
            if (pwInput && toggleBtn) {
                toggleBtn.addEventListener('click', function () {
                    const isHidden = pwInput.type === 'password';
                    pwInput.type = isHidden ? 'text' : 'password';
                    toggleBtn.textContent = isHidden ? 'Sembunyi' : 'Lihat';
                    toggleBtn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
                });
            }

            const forms = document.querySelectorAll('.panel-view form');
            const submitStates = [];
            forms.forEach(form => {
                const btn = form.querySelector('button[type="submit"]');
                if (!btn) return;
                const defaultLabel = btn.textContent;
                const loadingLabel = btn.getAttribute('data-loading-text') || 'Memproses...';
                submitStates.push({ btn, defaultLabel });

                form.addEventListener('submit', function (e) {
                    form.querySelectorAll('input[type="text"]').forEach(inp => {
                        inp.value = inp.value.trim();
                    });
                    if (!form.checkValidity()) {
                        form.reportValidity();
                        e.preventDefault();
                        return;
                    }
                    btn.disabled = true;
                    btn.textContent = loadingLabel;
                });
            });

            window.addEventListener('pageshow', function () {
                submitStates.forEach(item => {
                    item.btn.disabled = false;
                    item.btn.textContent = item.defaultLabel;
                });
            });
        })();
    </script>
</body>
</html>