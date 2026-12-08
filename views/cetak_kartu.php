<?php
require_once __DIR__ . '/../config/database.php';
$nis = $_GET['nis'] ?? '20261001';
$stmt = $pdo->prepare("SELECT s.*, k.nama_kelas FROM tb_siswa s JOIN tb_kelas k ON s.id_kelas = k.id_kelas WHERE s.nis = ?");
$stmt->execute([$nis]);
$siswa = $stmt->fetch();
if (!$siswa) die("Data siswa tidak ditemukan.");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Kartu Pelajar — <?= htmlspecialchars($siswa['nama_siswa']) ?></title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #e2e8f0; display: flex; flex-direction: column; align-items: center; padding: 30px; }
        .id-card { width: 8.56cm; height: 5.4cm; background: #ffffff; border-radius: 10px; box-shadow: 0 8px 20px rgba(0,0,0,0.15); overflow: hidden; border: 1px solid #cbd5e1; display: flex; flex-direction: column; justify-content: space-between; }
        .card-header { background: linear-gradient(90deg, #065f46, #0f4c81); color: #fff; padding: 8px 12px; text-align: center; }
        .card-header h2 { margin: 0; font-size: 10pt; }
        .card-header p { margin: 1px 0 0; font-size: 6.8pt; opacity: 0.9; }
        .card-body { display: flex; align-items: center; justify-content: space-between; padding: 10px 14px; gap: 10px; }
        .photo-box { width: 1.8cm; height: 2.3cm; background: #f1f5f9; border: 1px solid #94a3b8; border-radius: 4px; display: flex; align-items: center; justify-content: center; font-size: 7pt; color: #64748b; text-align: center; }
        .info-box { flex: 1; font-size: 8pt; line-height: 1.45; }
        .info-box .name { font-weight: 700; font-size: 9pt; color: #0f172a; margin-bottom: 2px; }
        .qr-box { padding: 4px; background: #fff; border: 1px solid #e2e8f0; border-radius: 6px; }
        .card-footer { background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 4px 12px; font-size: 6.6pt; color: #475569; display: flex; justify-content: space-between; }
        @media print { body { background: none; padding: 0; } .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="id-card">
        <div class="card-header">
            <h2>MADRASAH TARBIYAH ISLAMIYAH PANINGGAHAN</h2>
            <p>KARTU PELAJAR & ABSENSI TERPUSAT E-CAMPUS</p>
        </div>
        <div class="card-body">
            <div class="photo-box">FOTO<br>3 x 4 cm</div>
            <div class="info-box">
                <div class="name"><?= htmlspecialchars($siswa['nama_siswa']) ?></div>
                <div>NIS : <strong><?= htmlspecialchars($siswa['nis']) ?></strong></div>
                <div>Kelas : <?= htmlspecialchars($siswa['nama_kelas']) ?></div>
                <div>Status : Santri Aktif</div>
            </div>
            <div class="qr-box" id="qrcode"></div>
        </div>
        <div class="card-footer">
            <span>Token: <?= htmlspecialchars($siswa['kode_qr']) ?></span>
            <span>MTI Paninggahan</span>
        </div>
    </div>
    <button class="no-print" onclick="window.print()" style="margin-top:18px; padding:10px 20px; background:#0f4c81; color:#fff; border:none; border-radius:8px; cursor:pointer; font-weight:600;">Cetak Kartu Pelajar (PDF / Printer)</button>
    <script>
        new QRCode(document.getElementById("qrcode"), { text: "<?= htmlspecialchars($siswa['kode_qr']) ?>", width: 72, height: 72, correctLevel: QRCode.CorrectLevel.H });
    </script>
</body>
</html>
