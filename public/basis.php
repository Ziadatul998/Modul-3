<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/KnowledgeBase.php';
$kb = KnowledgeBase::muat(get_pdo());
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Basis Aturan</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<nav>
  <span class="brand">🌶️ FuzzyHarga Cabai</span>
  <a href="index.php">Prediksi</a><a href="basis.php" class="active">Basis Aturan</a>
  <a href="riwayat.php">Riwayat</a><a href="evaluasi.php">Evaluasi Dataset</a><a href="blackbox.php">Uji Black-Box</a>
</nav>
<div class="container card">
  <h3>📚 Basis Pengetahuan (27 Aturan IF-THEN)</h3>
  <table>
    <tr><th>Kode</th><th>Kesegaran</th><th>Panjang</th><th>Cacat</th><th>Konsekuen Harga</th></tr>
    <?php foreach ($kb['aturan'] as $r): ?>
    <tr>
      <td><strong><?= e($r['kode']) ?></strong></td>
      <td><?= e($r['if']['kesegaran']) ?></td>
      <td><?= e($r['if']['panjang']) ?></td>
      <td><?= e($r['if']['cacat']) ?></td>
      <td><span class="badge b-<?= strtolower($r['then']) ?>"><?= e($r['then']) ?></span></td>
    </tr>
    <?php endforeach; ?>
  </table>
</div>
</body>
</html>