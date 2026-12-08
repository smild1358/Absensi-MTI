<?php
session_start();
require_once __DIR__ . '/../config/database.php';

$namaUser = $_SESSION['nama_lengkap'] ?? 'Petugas Piket';
$roleUser = strtolower((string)($_SESSION['role'] ?? 'piket'));
$isAdmin  = ($roleUser === 'admin');

$pesan = '';
$pesanError = '';
$kelasList = $isAdmin
    ? $pdo->query("SELECT * FROM tb_kelas ORDER BY nama_kelas ASC")->fetchAll()
    : [];

if ($isAdmin && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $nis = trim($_POST['nis'] ?? '');
    $nama = trim($_POST['nama_siswa'] ?? '');
    $jk = ($_POST['jenis_kelamin'] ?? 'L') === 'P' ? 'P' : 'L';
    $id_kelas = (int)($_POST['id_kelas'] ?? ($kelasList[0]['id_kelas'] ?? 1));
    $hp = trim($_POST['no_hp_wali'] ?? '');
    $kode_qr = "MTI-QR-" . $nis . "-" . strtoupper(bin2hex(random_bytes(2)));

    if ($nis !== '' && $nama !== '') {
        $stmt = $pdo->prepare("REPLACE INTO tb_siswa (nis, nama_siswa, jenis_kelamin, id_kelas, no_hp_wali, kode_qr, status_aktif) VALUES (?, ?, ?, ?, ?, ?, 1)");
        $stmt->execute([$nis, $nama, $jk, $id_kelas, $hp, $kode_qr]);
        $pesan = "Data siswa <b>" . htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') . "</b> tersimpan dengan Token QR: <code class='qr-tag'>" . htmlspecialchars($kode_qr, ENT_QUOTES, 'UTF-8') . "</code>";
    } else {
        $pesanError = "NIS dan Nama Lengkap Siswa wajib diisi.";
    }
}

$siswaList = $isAdmin
    ? $pdo->query("SELECT s.*, k.nama_kelas FROM tb_siswa s JOIN tb_kelas k ON s.id_kelas = k.id_kelas ORDER BY s.nis ASC")->fetchAll()
    : [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa & Generate QR — MTI Paninggahan</title>
    <style>
        :root {
            --emerald-dark: #064e3b;
            --emerald-main: #059669;
            --emerald-soft: #ecfdf5;
            --navy-dark: #0f4c81;
            --navy-deep: #1e3a8a;
            --amber-main: #d97706;
            --amber-soft: #fffbeb;
            --danger-main: #dc2626;
            --danger-soft: #fef2f2;
            --slate-900: #0f172a;
            --slate-700: #334155;
            --slate-500: #64748b;
            --slate-300: #cbd5e1;
            --slate-200: #e2e8f0;
            --slate-100: #f1f5f9;
            --slate-50: #f8fafc;
        }
        *, *::before, *::after { box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
            margin: 0;
            background:
                radial-gradient(circle at 12% 0%, rgba(5, 150, 105, 0.08), transparent 36%),
                radial-gradient(circle at 88% 10%, rgba(15, 76, 129, 0.08), transparent 40%),
                var(--slate-100);
            color: var(--slate-900);
            line-height: 1.5;
        }
        .topbar {
            background: linear-gradient(135deg, var(--emerald-dark) 0%, var(--navy-dark) 62%, var(--navy-deep) 100%);
            color: #ffffff;
            padding: 16px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.16);
            position: relative;
        }
        .topbar::after {
            content: "";
            position: absolute;
            bottom: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, #10b981, #38bdf8, #059669);
        }
        .brand-title {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            font-size: 1.05rem;
            font-weight: 800;
            letter-spacing: 0.2px;
        }
        .brand-pill {
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.28);
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 700;
        }
        .brand-sub { font-size: 0.8rem; opacity: 0.88; margin-top: 2px; }
        .user-box { text-align: right; font-size: 0.85rem; }
        .logout-link {
            display: inline-block;
            margin-top: 4px;
            color: #fde68a;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.78rem;
            padding: 2px 9px;
            border-radius: 6px;
            background: rgba(0, 0, 0, 0.22);
            transition: background-color 0.15s ease;
        }
        .logout-link:hover { background: rgba(0, 0, 0, 0.38); }
        .nav {
            background: #ffffff;
            border-bottom: 1px solid var(--slate-200);
            padding: 0 28px;
            display: flex;
            gap: 8px;
            overflow-x: auto;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);
        }
        .nav a {
            text-decoration: none;
            color: var(--slate-700);
            padding: 13px 14px;
            font-weight: 600;
            font-size: 0.88rem;
            border-bottom: 3px solid transparent;
            white-space: nowrap;
            transition: all 0.18s ease;
        }
        .nav a:hover { color: var(--navy-dark); background: var(--slate-50); }
        .nav a.active {
            color: var(--navy-dark);
            border-bottom-color: var(--emerald-main);
            background: linear-gradient(180deg, transparent 70%, rgba(5, 150, 105, 0.08) 100%);
        }
        .wrap { max-width: 1180px; margin: 26px auto; padding: 0 20px; }
        .card {
            background: #ffffff;
            border-radius: 16px;
            padding: 22px 24px;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.05);
            border: 1px solid var(--slate-200);
            margin-bottom: 22px;
            position: relative;
            overflow: hidden;
        }
        .card-accent::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--emerald-main), var(--navy-dark));
        }
        .card-title {
            margin: 0 0 14px;
            font-size: 1.05rem;
            font-weight: 800;
            color: var(--navy-dark);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 10px 16px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.88rem;
            border: none;
            cursor: pointer;
            transition: transform 0.15s ease, box-shadow 0.2s ease, filter 0.2s ease;
        }
        .btn:hover { transform: translateY(-1px); filter: brightness(1.05); }
        .btn:active { transform: translateY(0); }
        .btn:focus-visible { outline: 3px solid rgba(15, 76, 129, 0.3); outline-offset: 2px; }
        .btn-primary {
            background: linear-gradient(90deg, var(--navy-dark), var(--navy-deep));
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(15, 76, 129, 0.22);
        }
        .btn-emerald {
            background: linear-gradient(90deg, var(--emerald-dark), var(--emerald-main));
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.22);
        }
        .btn-outline {
            background: #ffffff;
            color: var(--navy-dark);
            border: 1.5px solid var(--slate-300);
        }
        .btn-sm { padding: 6px 12px; font-size: 0.8rem; border-radius: 8px; }
        .table-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 14px;
        }
        .search-input {
            max-width: 280px;
            padding: 8px 12px;
            font-size: 0.86rem;
        }
        .table-responsive { width: 100%; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 0.88rem; }
        th, td { padding: 11px 12px; text-align: left; border-bottom: 1px solid var(--slate-200); }
        th {
            background: var(--slate-50);
            color: var(--slate-700);
            font-weight: 700;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        tr:hover td { background: var(--slate-50); }
        .pill {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 700;
        }
        .pill-hadir { background: var(--emerald-soft); color: var(--emerald-dark); border: 1px solid #a7f3d0; }
        .pill-terlambat { background: var(--amber-soft); color: #92400e; border: 1px solid #fde68a; }
        .pill-info { background: #eff6ff; color: var(--navy-dark); border: 1px solid #bfdbfe; }
        code.qr-tag {
            background: var(--slate-100);
            color: var(--navy-dark);
            padding: 3px 8px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.82rem;
            border: 1px solid var(--slate-200);
        }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
        }
        label { display: block; font-size: 0.84rem; font-weight: 600; color: var(--slate-700); margin-bottom: 6px; }
        input, select {
            width: 100%;
            padding: 10px 12px;
            border: 1.5px solid var(--slate-300);
            border-radius: 10px;
            font-size: 0.92rem;
            font-family: inherit;
            background: var(--slate-50);
            color: var(--slate-900);
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
        }
        input:focus, select:focus {
            outline: none;
            border-color: var(--navy-dark);
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(15, 76, 129, 0.12);
        }
        .alert-success {
            background: var(--emerald-soft); color: var(--emerald-dark);
            border: 1px solid #a7f3d0; border-left: 4px solid var(--emerald-main);
            padding: 12px 14px; border-radius: 10px; margin-bottom: 16px; font-size: 0.9rem;
        }
        .alert-error {
            background: var(--danger-soft); color: var(--danger-main);
            border: 1px solid #fecaca; border-left: 4px solid var(--danger-main);
            padding: 12px 14px; border-radius: 10px; margin-bottom: 16px; font-size: 0.9rem;
        }
        .form-note { font-size: 0.78rem; color: var(--slate-500); }
        @media (max-width: 640px) {
            .topbar { padding: 14px 18px; }
            .nav { padding: 0 14px; }
            .user-box { text-align: left; }
            .card { padding: 18px 16px; }
            .search-input { max-width: 100%; }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <div>
            <div class="brand-title">
                <span>MANAJEMEN DATA SISWA &amp; GENERATOR QR CODE</span>
                <span class="brand-pill">MASTER DATA</span>
            </div>
            <div class="brand-sub">MTI Paninggahan • Registrasi Siswa &amp; Token Identitas QR</div>
        </div>
        <div class="user-box">
            <div><strong><?= htmlspecialchars($namaUser, ENT_QUOTES, 'UTF-8') ?></strong> (<?= htmlspecialchars(strtoupper($roleUser), ENT_QUOTES, 'UTF-8') ?>)</div>
            <a href="../controllers/AuthController.php?action=logout" class="logout-link">Keluar Sistem</a>
        </div>
    </header>
    <nav class="nav">
        <a href="dashboard.php">Dashboard</a>
        <?php if (!in_array($roleUser, ['ortu', 'siswa'], true)): ?>
            <a href="scanner_absensi.php">Scanner QR Terpusat</a>
        <?php endif; ?>
        <?php if ($isAdmin): ?>
            <a href="form_siswa.php" class="active">Data Siswa &amp; QR</a>
        <?php endif; ?>
        <a href="cetak_kartu.php">Cetak Kartu Pelajar</a>
        <a href="laporan_absensi.php">Laporan Kehadiran</a>
    </nav>

    <main class="wrap">
        <?php if (!$isAdmin): ?>
            <section class="card card-accent">
                <h2 class="card-title"><span>Akses Terbatas — Khusus Administrator</span></h2>
                <div class="alert-error" style="margin-bottom: 16px;">
                    Akun dengan peran <strong><?= htmlspecialchars(strtoupper($roleUser), ENT_QUOTES, 'UTF-8') ?></strong> tidak memiliki hak akses untuk mengelola data master siswa maupun men-generate token QR baru.
                </div>
                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <a href="dashboard.php" class="btn btn-primary">Kembali ke Dashboard</a>
                    <?php if (!in_array($roleUser, ['ortu', 'siswa'], true)): ?>
                        <a href="scanner_absensi.php" class="btn btn-emerald">Buka Scanner QR</a>
                    <?php endif; ?>
                    <a href="laporan_absensi.php" class="btn btn-outline">Lihat Laporan Kehadiran</a>
                </div>
            </section>
        <?php else: ?>
            <section class="card card-accent">
                <h2 class="card-title"><span>Form Input Siswa &amp; Generate QR Kartu Pelajar</span></h2>
                <?php if ($pesan): ?><div class="alert-success"><?= $pesan ?></div><?php endif; ?>
                <?php if ($pesanError): ?><div class="alert-error"><?= htmlspecialchars($pesanError, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
                <form method="POST">
                    <div class="form-grid">
                        <div>
                            <label for="nis">Nomor Induk Siswa (NIS)</label>
                            <input type="text" id="nis" name="nis" required placeholder="contoh: 20261003">
                        </div>
                        <div>
                            <label for="nama_siswa">Nama Lengkap Siswa</label>
                            <input type="text" id="nama_siswa" name="nama_siswa" required placeholder="Nama lengkap santri">
                        </div>
                        <div>
                            <label for="jenis_kelamin">Jenis Kelamin</label>
                            <select id="jenis_kelamin" name="jenis_kelamin">
                                <option value="L">Laki-laki (L)</option>
                                <option value="P">Perempuan (P)</option>
                            </select>
                        </div>
                        <div>
                            <label for="id_kelas">Kelas / Rombel</label>
                            <select id="id_kelas" name="id_kelas">
                                <?php foreach ($kelasList as $k): ?>
                                    <option value="<?= (int)$k['id_kelas'] ?>"><?= htmlspecialchars((string)$k['nama_kelas'], ENT_QUOTES, 'UTF-8') ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label for="no_hp_wali">No. HP Orang Tua / Wali</label>
                            <input type="text" id="no_hp_wali" name="no_hp_wali" placeholder="0812xxxxxxxx">
                        </div>
                    </div>
                    <div style="margin-top: 18px; display: flex; align-items: center; gap: 14px; flex-wrap: wrap;">
                        <button type="submit" class="btn btn-emerald">Simpan &amp; Generate QR Code</button>
                        <span class="form-note">Token QR unik akan dibuat otomatis saat data disimpan.</span>
                    </div>
                </form>
            </section>

            <section class="card">
                <h2 class="card-title">
                    <span>Daftar Siswa Terdaftar</span>
                    <span class="pill pill-info"><?= count($siswaList) ?> Siswa</span>
                </h2>
                <div class="table-toolbar">
                    <span class="form-note">Kelola data master dan cetak kartu QR tiap siswa.</span>
                    <input type="search" id="searchSiswa" class="search-input" placeholder="Cari NIS, nama, kelas, atau QR...">
                </div>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>NIS</th>
                                <th>Nama Siswa</th>
                                <th>L/P</th>
                                <th>Kelas</th>
                                <th>Kode QR</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="siswaTableBody">
                            <?php if (empty($siswaList)): ?>
                                <tr><td colspan="6" style="text-align:center; color:var(--slate-500); padding:20px;">Belum ada data siswa terdaftar.</td></tr>
                            <?php else: ?>
                                <?php foreach ($siswaList as $s): ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars((string)$s['nis'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                                        <td><?= htmlspecialchars((string)$s['nama_siswa'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars((string)$s['jenis_kelamin'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars((string)$s['nama_kelas'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><code class="qr-tag"><?= htmlspecialchars((string)$s['kode_qr'], ENT_QUOTES, 'UTF-8') ?></code></td>
                                        <td><a href="cetak_kartu.php?nis=<?= urlencode((string)$s['nis']) ?>" class="btn btn-sm btn-primary">Cetak Kartu</a></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        <?php endif; ?>
    </main>

    <script>
        (function () {
            const searchInput = document.getElementById('searchSiswa');
            const tbody = document.getElementById('siswaTableBody');
            if (!searchInput || !tbody) return;

            searchInput.addEventListener('input', function () {
                const q = this.value.toLowerCase().trim();
                const rows = tbody.querySelectorAll('tr');
                rows.forEach(row => {
                    if (row.querySelector('td[colspan]')) return;
                    const match = row.textContent.toLowerCase().includes(q);
                    row.style.display = match ? '' : 'none';
                });
            });
        })();
    </script>
</body>
</html>