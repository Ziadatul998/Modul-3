<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/KnowledgeBase.php';
require_once __DIR__ . '/../src/FuzzyEngine.php';
require_once __DIR__ . '/../src/BlackBox.php';

$engine = new FuzzyEngine(KnowledgeBase::muat(get_pdo()));
$hasil = BlackBox::jalankan($engine);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Pengujian Black-Box</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<nav>
  <span class="brand">🌶️ FuzzyHarga Cabai</span>
  <a href="index.php">Prediksi</a><a href="basis.php">Basis Aturan</a>
  <a href="riwayat.php">Riwayat</a><a href="evaluasi.php">Evaluasi Dataset</a><a href="blackbox.php" class="active">Uji Black-Box</a>
</nav>
<div class="container card">
  <h3>🧪 Matriks Pengujian Black-Box (15 Kasus)</h3>
  <table>
    <tr><th>ID</th><th>Skenario</th><th>Input</th><th>Diharapkan</th><th>Aktual</th><th>Status</th></tr>
    <?php foreach ($hasil as $r): ?>
    <tr>
      <td><strong><?= e($r['id']) ?></strong></td>
      <td><?= e($r['skenario']) ?></td>
      <td><?= e($r['input']) ?></td>
      <td><?= e($r['diharapkan']) ?></td>
      <td><?= e($r['aktual']) ?></td>
      <td><span class="badge <?= $r['lulus'] ? 'b-murah' : 'b-mahal' ?>"><?= $r['lulus'] ? 'PASS' : 'FAIL' ?></span></td>
    </tr>
    <?php endforeach; ?>
  </table>
</div>
</body>
</html>