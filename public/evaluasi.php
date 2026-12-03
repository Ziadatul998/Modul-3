<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/KnowledgeBase.php';
require_once __DIR__ . '/../src/FuzzyEngine.php';
require_once __DIR__ . '/../src/Evaluator.php';

$pdo = get_pdo();
$engine = new FuzzyEngine(KnowledgeBase::muat($pdo));
$kasus = $pdo->query('SELECT * FROM kasus_uji ORDER BY id')->fetchAll();
$ev = (new Evaluator($engine))->batch($kasus);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Evaluasi Dataset</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<nav>
  <span class="brand">🌶️ FuzzyHarga Cabai</span>
  <a href="index.php">Prediksi</a><a href="basis.php">Basis Aturan</a>
  <a href="riwayat.php">Riwayat</a><a href="evaluasi.php" class="active">Evaluasi Dataset</a><a href="blackbox.php">Uji Black-Box</a>
</nav>
<div class="container">
  <div class="card">
    <h3>📐 Metrik Evaluasi Dataset (N = <?= $ev['n'] ?>)</h3>
    <p>
      <strong>MAE:</strong> <?= FuzzyEngine::rupiah($ev['mae']) ?> ·
      <strong>RMSE:</strong> <?= FuzzyEngine::rupiah($ev['rmse']) ?> ·
      <strong>MAPE:</strong> <?= number_format($ev['mape'], 2, ',', '.') ?>% ·
      <strong>Bias:</strong> <?= FuzzyEngine::rupiah($ev['bias']) ?> ·
      <strong>Aturan Terpakai:</strong> <?= $ev['aturan_terpakai'] ?> / 27
    </p>
  </div>
  <div class="card">
    <table>
      <tr><th>Kode</th><th>Input (cm; hari; %)</th><th>Aktual</th><th>Prediksi</th><th>Selisih</th><th>Kategori</th></tr>
      <?php foreach ($ev['baris'] as $b): ?>
      <tr>
        <td><strong><?= e($b['kode']) ?></strong></td>
        <td><?= "{$b['panjang']}; {$b['kesegaran']}; {$b['cacat']}" ?></td>
        <td><?= FuzzyEngine::rupiah((float)$b['harga_aktual']) ?></td>
        <td><?= FuzzyEngine::rupiah((float)$b['prediksi']) ?></td>
        <td><?= FuzzyEngine::rupiah((float)$b['error']) ?></td>
        <td><span class="badge b-<?= strtolower($b['kategori']) ?>"><?= e($b['kategori']) ?></span></td>
      </tr>
      <?php endforeach; ?>
    </table>
  </div>
</div>
</body>
</html>