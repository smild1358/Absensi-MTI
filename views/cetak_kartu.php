<?php
session_start();
require_once __DIR__ . '/../config/database.php';

$roleUser    = strtolower((string)($_SESSION['role'] ?? 'piket'));
$isAdmin     = ($roleUser === 'admin');
$isOrtuSiswa = in_array($roleUser, ['ortu', 'siswa'], true);
$nisTerkunci = (string)($_SESSION['nis_terkait'] ?? '20261001');

$allSiswa = $isOrtuSiswa
    ? []
    : $pdo->query("
        SELECT s.nis, s.nama_siswa, k.nama_kelas
        FROM tb_siswa s
        JOIN tb_kelas k ON s.id_kelas = k.id_kelas
        ORDER BY s.nis ASC
    ")->fetchAll();

$nis = $isOrtuSiswa
    ? $nisTerkunci
    : trim($_GET['nis'] ?? ($allSiswa[0]['nis'] ?? '20261001'));

$stmt = $pdo->prepare("
    SELECT s.*, k.nama_kelas
    FROM tb_siswa s
    JOIN tb_kelas k ON s.id_kelas = k.id_kelas
    WHERE s.nis = ?
");
$stmt->execute([$nis]);
$siswa = $stmt->fetch();

if (!$siswa && $isOrtuSiswa) {
    $stmt->execute(['20261001']);
    $siswa = $stmt->fetch();
}

if (!$siswa) {
    die("Data siswa tidak ditemukan.");
}

$jkLabel = ($siswa['jenis_kelamin'] ?? '') === 'P' ? 'Perempuan (P)' : 'Laki-laki (L)';
$statusLabel = ((int)($siswa['status_aktif'] ?? 1) === 1) ? 'Santri Aktif' : 'Nonaktif';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Kartu Pelajar — <?= htmlspecialchars((string)$siswa['nama_siswa'], ENT_QUOTES, 'UTF-8') ?></title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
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
        }
        *, *::before, *::after { box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 28px 16px 40px;
            color: var(--slate-900);
            background:
                radial-gradient(circle at 12% 12%, rgba(16, 185, 129, 0.16), transparent 40%),
                radial-gradient(circle at 88% 88%, rgba(15, 76, 129, 0.18), transparent 45%),
                linear-gradient(180deg, #e2e8f0 0%, #cbd5e1 100%);
        }
        .studio-panel {
            width: 100%;
            max-width: 680px;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(10px);
            border-radius: 18px;
            padding: 20px 22px 24px;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.14), 0 0 0 1px rgba(255, 255, 255, 0.7);
            position: relative;
            overflow: hidden;
        }
        .studio-panel::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--emerald-main), var(--navy-dark), var(--navy-deep));
        }
        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 18px;
            padding-bottom: 14px;
            border-bottom: 1px solid var(--slate-200);
        }
        .toolbar-title { display: flex; flex-direction: column; gap: 3px; }
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            width: fit-content;
            background: var(--emerald-soft);
            color: var(--emerald-dark);
            border: 1px solid #a7f3d0;
            font-weight: 700;
            font-size: 0.7rem;
            padding: 3px 9px;
            border-radius: 999px;
        }
        .dot {
            width: 6px; height: 6px; border-radius: 50%;
            background: var(--emerald-main);
        }
        .toolbar-heading { font-size: 1rem; font-weight: 800; color: var(--navy-dark); }
        .locked-pill {
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--navy-dark);
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            padding: 5px 10px;
            border-radius: 999px;
        }
        .select-form { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        .select-form select {
            padding: 8px 12px;
            border-radius: 9px;
            border: 1.5px solid var(--slate-300);
            background: var(--slate-50);
            color: var(--slate-900);
            font-size: 0.86rem;
            font-weight: 600;
            max-width: 280px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
        }
        .select-form select:focus {
            outline: none;
            border-color: var(--navy-dark);
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(15, 76, 129, 0.12);
        }
        .preview-stage {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 22px 14px;
            border-radius: 14px;
            background: linear-gradient(135deg, #f8fafc 0%, #eef2f6 100%);
            border: 1.5px dashed var(--slate-300);
        }
        .id-card {
            width: 8.56cm;
            height: 5.4cm;
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 12px 26px rgba(15, 23, 42, 0.2);
            overflow: hidden;
            border: 1px solid var(--slate-300);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
        }
        .card-header {
            background: linear-gradient(135deg, var(--emerald-dark) 0%, #065f46 38%, var(--navy-dark) 100%);
            color: #fff;
            padding: 8px 12px;
            text-align: center;
            border-bottom: 2px solid var(--emerald-light);
        }
        .card-header h2 { margin: 0; font-size: 10pt; font-weight: 800; letter-spacing: 0.4px; }
        .card-header p { margin: 2px 0 0; font-size: 6.9pt; font-weight: 600; opacity: 0.94; letter-spacing: 0.3px; }
        .card-body {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 9px 14px;
            gap: 10px;
            flex: 1;
            background:
                radial-gradient(circle at top right, rgba(5, 150, 105, 0.06), transparent 45%),
                linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        }
        .photo-box {
            width: 1.8cm; height: 2.3cm;
            background: var(--slate-100);
            border: 1.5px dashed #94a3b8;
            border-radius: 5px;
            display: flex; align-items: center; justify-content: center;
            font-size: 7pt; font-weight: 700; color: var(--slate-500);
            text-align: center; line-height: 1.35; flex-shrink: 0;
        }
        .info-box { flex: 1; font-size: 8.1pt; line-height: 1.45; color: var(--slate-700); min-width: 0; }
        .info-box .name {
            font-weight: 800; font-size: 9.2pt; color: var(--slate-900);
            margin-bottom: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .status-tag {
            display: inline-block;
            background: var(--emerald-soft);
            color: var(--emerald-dark);
            border: 1px solid #a7f3d0;
            font-weight: 700; font-size: 6.8pt;
            padding: 0 6px; border-radius: 999px;
        }
        .qr-box {
            padding: 4px; background: #fff;
            border: 1px solid var(--slate-200); border-radius: 7px;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.07); flex-shrink: 0;
        }
        .card-footer {
            background: var(--emerald-soft); border-top: 1px solid #a7f3d0;
            padding: 4px 12px; font-size: 6.7pt; font-weight: 600;
            color: var(--emerald-dark); display: flex; justify-content: space-between; gap: 8px;
        }
        .lampiran-note {
            margin-top: 12px;
            font-size: 0.78rem;
            color: var(--slate-500);
            text-align: center;
            line-height: 1.45;
        }
        .action-bar {
            margin-top: 18px; display: flex; justify-content: center;
            align-items: center; gap: 10px; flex-wrap: wrap;
        }
        .btn {
            display: inline-flex; align-items: center; justify-content: center;
            padding: 10px 18px; border-radius: 10px; font-size: 0.9rem;
            font-weight: 700; text-decoration: none; border: none; cursor: pointer;
            transition: transform 0.15s ease, box-shadow 0.2s ease, filter 0.2s ease;
        }
        .btn:hover { transform: translateY(-1px); filter: brightness(1.04); }
        .btn:active { transform: translateY(0); }
        .btn:focus-visible { outline: 3px solid rgba(15, 76, 129, 0.3); outline-offset: 2px; }
        .btn-print {
            background: linear-gradient(90deg, var(--navy-dark) 0%, var(--emerald-main) 100%);
            color: #fff; box-shadow: 0 6px 16px rgba(15, 76, 129, 0.25);
        }
        .btn-back {
            background: #ffffff; color: var(--navy-dark); border: 1.5px solid var(--slate-300);
        }
        .btn-back:hover { background: var(--slate-50); }
        @media (max-width: 480px) {
            body { padding: 18px 12px 28px; }
            .studio-panel { padding: 16px 14px 20px; border-radius: 14px; }
            .preview-stage { overflow-x: auto; padding: 16px 8px; }
        }
        @media print {
            body { background: none !important; padding: 0 !important; display: block !important; }
            .studio-panel { background: none !important; box-shadow: none !important; padding: 0 !important; max-width: none !important; border-radius: 0 !important; }
            .studio-panel::before { display: none !important; }
            .preview-stage { background: none !important; border: none !important; padding: 0 !important; align-items: flex-start !important; }
            .id-card { box-shadow: none !important; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
    <div class="studio-panel">
        <div class="toolbar no-print">
            <div class="toolbar-title">
                <span class="badge"><span class="dot"></span>E-CAMPUS STYLE • MTI PANINGGAHAN</span>
                <span class="toolbar-heading">Pratinjau Kartu Pelajar QR Code</span>
            </div>
            <?php if ($isOrtuSiswa): ?>
                <span class="locked-pill">NIS Terkunci: <?= htmlspecialchars((string)$siswa['nis'], ENT_QUOTES, 'UTF-8') ?></span>
            <?php elseif (!empty($allSiswa)): ?>
                <form method="GET" class="select-form">
                    <select name="nis" aria-label="Pilih Siswa" onchange="this.form.submit()">
                        <?php foreach ($allSiswa as $item): ?>
                            <option value="<?= htmlspecialchars((string)$item['nis'], ENT_QUOTES, 'UTF-8') ?>" <?= $item['nis'] === $siswa['nis'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars((string)$item['nis'] . ' — ' . (string)$item['nama_siswa'] . ' (' . (string)$item['nama_kelas'] . ')', ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </form>
            <?php endif; ?>
        </div>

        <div class="preview-stage">
            <div class="id-card">
                <div class="card-header">
                    <h2>MADRASAH TARBIYAH ISLAMIYAH PANINGGAHAN</h2>
                    <p>KARTU PELAJAR &amp; ABSENSI TERPUSAT E-CAMPUS</p>
                </div>
                <div class="card-body">
                    <div class="photo-box">FOTO<br>3 x 4 cm</div>
                    <div class="info-box">
                        <div class="name"><?= htmlspecialchars((string)$siswa['nama_siswa'], ENT_QUOTES, 'UTF-8') ?></div>
                        <div>NIS : <strong><?= htmlspecialchars((string)$siswa['nis'], ENT_QUOTES, 'UTF-8') ?></strong></div>
                        <div>Kelas : <?= htmlspecialchars((string)$siswa['nama_kelas'], ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($jkLabel, ENT_QUOTES, 'UTF-8') ?>)</div>
                        <div>Status : <span class="status-tag"><?= htmlspecialchars($statusLabel, ENT_QUOTES, 'UTF-8') ?></span></div>
                    </div>
                    <div class="qr-box" id="qrcode"></div>
                </div>
                <div class="card-footer">
                    <span>Token: <?= htmlspecialchars((string)$siswa['kode_qr'], ENT_QUOTES, 'UTF-8') ?></span>
                    <span>Berlaku Selama Menjadi Siswa</span>
                </div>
            </div>
            <div class="lampiran-note no-print">
                Lampiran kartu berukuran standar CR80 (8,56 × 5,4 cm). Dapat dicetak atau disimpan sebagai PDF mandiri bila kartu hilang/rusak.
            </div>
        </div>

        <div class="action-bar no-print">
            <button type="button" class="btn btn-print" onclick="window.print()">
                Cetak / Unduh Kartu Pelajar (PDF / Printer)
            </button>
            <?php if ($isAdmin): ?>
                <a href="form_siswa.php" class="btn btn-back">Data Siswa</a>
            <?php endif; ?>
            <a href="dashboard.php" class="btn btn-back">Dashboard</a>
        </div>
    </div>

    <script>
        new QRCode(document.getElementById("qrcode"), {
            text: <?= json_encode((string)$siswa['kode_qr']) ?>,
            width: 72,
            height: 72,
            correctLevel: QRCode.CorrectLevel.H
        });
    </script>
</body>
</html>