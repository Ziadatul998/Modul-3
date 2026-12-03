<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/FuzzyEngine.php';
$rows = get_pdo()->query('SELECT * FROM riwayat_prediksi ORDER BY id DESC LIMIT 50')->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Riwayat Prediksi</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<nav>
  <span class="brand">🌶️ FuzzyHarga Cabai</span>
  <a href="index.php">Prediksi</a><a href="basis.php">Basis Aturan</a>
  <a href="riwayat.php" class="active">Riwayat</a><a href="evaluasi.php">Evaluasi Dataset</a><a href="blackbox.php">Uji Black-Box</a>
</nav>
<div class="container card">
  <h3>🕒 Riwayat Prediksi Tersimpan</h3>
  <table>
    <tr><th>Waktu</th><th>Panjang</th><th>Kesegaran</th><th>Cacat</th><th>Harga Prediksi</th><th>Kategori</th><th>Aturan Aktif</th></tr>
    <?php foreach ($rows as $r): ?>
    <tr>
      <td><?= e($r['waktu']) ?></td>
      <td><?= $r['panjang'] ?> cm</td>
      <td><?= $r['kesegaran'] ?> hari</td>
      <td><?= $r['cacat'] ?>%</td>
      <td><strong><?= FuzzyEngine::rupiah((float)$r['harga']) ?></strong></td>
      <td><span class="badge b-<?= strtolower($r['kategori']) ?>"><?= e($r['kategori']) ?></span></td>
      <td><?= e($r['aturan_aktif']) ?></td>
    </tr>
    <?php endforeach; ?>
  </table>
</div>
</body>
</html>