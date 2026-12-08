<?php
require_once __DIR__ . '/../config/database.php';
$pesan = '';
$kelasList = $pdo->query("SELECT * FROM tb_kelas ORDER BY nama_kelas ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nis = trim($_POST['nis'] ?? '');
    $nama = trim($_POST['nama_siswa'] ?? '');
    $jk = $_POST['jenis_kelamin'] ?? 'L';
    $id_kelas = (int)($_POST['id_kelas'] ?? 1);
    $hp = trim($_POST['no_hp_wali'] ?? '');
    $kode_qr = "MTI-QR-" . $nis . "-" . strtoupper(bin2hex(random_bytes(2)));

    if ($nis !== '' && $nama !== '') {
        $stmt = $pdo->prepare("REPLACE INTO tb_siswa (nis, nama_siswa, jenis_kelamin, id_kelas, no_hp_wali, kode_qr, status_aktif) VALUES (?, ?, ?, ?, ?, ?, 1)");
        $stmt->execute([$nis, $nama, $jk, $id_kelas, $hp, $kode_qr]);
        $pesan = "Data siswa <b>$nama</b> tersimpan dengan Kode QR: <code>$kode_qr</code>";
    }
}

$siswaList = $pdo->query("SELECT s.*, k.nama_kelas FROM tb_siswa s JOIN tb_kelas k ON s.id_kelas = k.id_kelas ORDER BY s.nis ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Siswa & Generate QR — MTI Paninggahan</title>
    <style>
        body { font-family: 'Segoe UI', system-ui, sans-serif; margin: 0; background: #f1f5f9; color: #1e293b; }
        .topbar { background: #0f4c81; color: #fff; padding: 14px 28px; display: flex; justify-content: space-between; align-items: center; }
        .topbar a { color: #fff; text-decoration: none; font-size: 0.85rem; }
        .wrap { max-width: 1150px; margin: 24px auto; padding: 0 20px; }
        .card { background: #fff; border-radius: 14px; padding: 20px; box-shadow: 0 4px 12px rgba(15,23,42,0.05); margin-bottom: 20px; }
        .grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px; }
        label { display: block; font-size: 0.84rem; font-weight: 600; margin-bottom: 5px; }
        input, select { width: 100%; box-sizing: border-box; padding: 9px 11px; border: 1px solid #cbd5e1; border-radius: 8px; }
        button { margin-top: 14px; padding: 10px 18px; background: #059669; color: #fff; border: none; border-radius: 8px; font-weight: 700; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; font-size: 0.88rem; }
        th, td { padding: 9px 10px; border-bottom: 1px solid #e2e8f0; text-align: left; }
        th { background: #f8fafc; }
        .alert { background: #ecfdf5; color: #065f46; padding: 12px; border-radius: 8px; margin-bottom: 14px; }
    </style>
</head>
<body>
    <div class="topbar">
        <strong>MANAJEMEN DATA SISWA & GENERATOR QR CODE</strong>
        <a href="dashboard.php">Dashboard</a>
    </div>
    <div class="wrap">
        <div class="card">
            <h3 style="margin-top:0; color:#0f4c81;">Form Input Siswa & Generate QR Kartu Pelajar</h3>
            <?php if ($pesan): ?><div class="alert"><?= $pesan ?></div><?php endif; ?>
            <form method="POST">
                <div class="grid">
                    <div><label>NIS</label><input type="text" name="nis" required placeholder="20261003"></div>
                    <div><label>Nama Lengkap Siswa</label><input type="text" name="nama_siswa" required placeholder="Nama lengkap"></div>
                    <div>
                        <label>Jenis Kelamin</label>
                        <select name="jenis_kelamin"><option value="L">Laki-laki (L)</option><option value="P">Perempuan (P)</option></select>
                    </div>
                    <div>
                        <label>Kelas</label>
                        <select name="id_kelas">
                            <?php foreach ($kelasList as $k): ?>
                                <option value="<?= $k['id_kelas'] ?>"><?= htmlspecialchars($k['nama_kelas']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div><label>No. HP Orang Tua / Wali</label><input type="text" name="no_hp_wali" placeholder="0812xxxxxxxx"></div>
                </div>
                <button type="submit">Simpan & Generate QR Code</button>
            </form>
        </div>
        <div class="card">
            <h3 style="margin-top:0; color:#0f4c81;">Daftar Siswa Terdaftar</h3>
            <table>
                <thead><tr><th>NIS</th><th>Nama Siswa</th><th>Kelas</th><th>Kode QR</th><th>Aksi</th></tr></thead>
                <tbody>
                    <?php foreach ($siswaList as $s): ?>
                        <tr>
                            <td><?= htmlspecialchars($s['nis']) ?></td>
                            <td><?= htmlspecialchars($s['nama_siswa']) ?></td>
                            <td><?= htmlspecialchars($s['nama_kelas']) ?></td>
                            <td><code><?= htmlspecialchars($s['kode_qr']) ?></code></td>
                            <td><a href="cetak_kartu.php?nis=<?= urlencode($s['nis']) ?>">Cetak Kartu</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
