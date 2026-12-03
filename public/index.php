<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/KnowledgeBase.php';
require_once __DIR__ . '/../src/FuzzyEngine.php';
require_once __DIR__ . '/../src/Chart.php';

$pdo = get_pdo();
$engine = new FuzzyEngine(KnowledgeBase::muat($pdo));
$vars = $engine->variabel();

$nilai = ['panjang' => '7.5', 'kesegaran' => '2.2', 'cacat' => '14'];
$hasil = null;
$galat = [];
$tersimpan = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok()) {
        $galat[] = 'Sesi formulir kedaluwarsa, silakan kirim ulang.';
    } else {
        foreach ($nilai as $k => $_) {
            $nilai[$k] = trim((string)($_POST[$k] ?? ''));
        }
        try {
            $hasil = $engine->infer($nilai);
            if (!empty($_POST['simpan'])) {
                $a = $hasil['alpha_label'];
                $kode = implode(', ', array_map(fn($r) => $r['kode'], $hasil['aturan_aktif']));
                $pdo->prepare('INSERT INTO riwayat_prediksi (panjang,kesegaran,cacat,harga,kategori,alpha_murah,alpha_sedang,alpha_mahal,aturan_aktif) VALUES (?,?,?,?,?,?,?,?,?)')
                    ->execute([
                        $hasil['input']['panjang'], $hasil['input']['kesegaran'], $hasil['input']['cacat'],
                        round($hasil['harga'], 2), $hasil['kategori'],
                        round($a['Murah'] ?? 0, 4), round($a['Sedang'] ?? 0, 4), round($a['Mahal'] ?? 0, 4),
                        mb_substr($kode, 0, 250)
                    ]);
                $tersimpan = true;
            }
        } catch (InvalidArgumentException $e) {
            $galat[] = $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>SPK Harga Cabai - Logika Fuzzy</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<nav>
  <span class="brand">🌶️ FuzzyHarga Cabai</span>
  <a href="index.php" class="active">Prediksi</a>
  <a href="basis.php">Basis Aturan</a>
  <a href="riwayat.php">Riwayat</a>
  <a href="evaluasi.php">Evaluasi Dataset</a>
  <a href="blackbox.php">Uji Black-Box</a>
</nav>

<div class="container">
  <div class="grid-2">
    <div class="card">
      <h3>⚙️ Parameter Masukan</h3>
      <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <?php
        $meta = [
            'panjang' => ['step' => '0.1', 'hint' => 'Kecil 3–6 cm, Sedang 5–9 cm, Besar 8–12 cm. Rentang valid 0–14.'],
            'kesegaran' => ['step' => '0.1', 'hint' => 'Sangat Segar < 1 hari, Cukup Segar 1–2 hari, Layu > 3 hari. Rentang valid 0–7.'],
            'cacat' => ['step' => '0.5', 'hint' => 'Sedikit 0–10 %, Sedang 8–25 %, Banyak > 20 %. Rentang valid 0–50.'],
        ];
        foreach (FuzzyEngine::INPUT as $k):
            $v = $vars[$k];
        ?>
        <div class="form-group">
          <label><strong><?= e($v['nama']) ?></strong> (<?= e($v['satuan']) ?>)</label>
          <div class="input-row">
            <input type="range" id="r_<?= $k ?>" min="<?= $v['min'] ?>" max="<?= $v['maks'] ?>" step="<?= $meta[$k]['step'] ?>" value="<?= e($nilai[$k]) ?>">
            <input type="text" id="n_<?= $k ?>" name="<?= $k ?>" value="<?= e($nilai[$k]) ?>">
          </div>
          <div class="hint"><?= $meta[$k]['hint'] ?></div>
        </div>
        <?php endforeach; ?>

        <div class="form-group">
          <label><input type="checkbox" name="simpan" value="1" checked> Simpan ke riwayat</label>
        </div>
        <button type="submit" class="btn">Hitung Harga & Tampilkan Grafik</button>
      </form>

      <div class="preview-box">
        <div style="font-size:12px;color:#64748b;">Pratinjau langsung (belum disimpan)</div>
        <div id="p_harga" style="font-size:22px;font-weight:700;margin:4px 0;">–</div>
        <div id="p_kat"></div>
        <div id="p_info" style="font-size:12px;color:#475569;margin-top:4px;"></div>
      </div>
    </div>

    <div class="card">
      <h3>📊 Hasil Rekomendasi</h3>
      <?php if ($galat): ?>
        <?php foreach ($galat as $g): ?>
          <div class="alert-err">⚠️ <?= e($g) ?></div>
        <?php endforeach; ?>
      <?php elseif ($hasil): ?>
        <?php if ($tersimpan): ?>
          <div class="alert-ok">✓ Hasil disimpan ke riwayat.</div>
        <?php endif; ?>
        <div class="price-big"><?= FuzzyEngine::rupiah($hasil['harga']) ?> <span style="font-size:16px;color:#64748b;">/ kg</span></div>
        <span class="badge b-<?= strtolower($hasil['kategori']) ?>"><?= e($hasil['kategori']) ?></span>
        <p style="margin-top:16px;"><strong>Rekomendasi:</strong> <?= e(FuzzyEngine::rekomendasi($hasil['kategori'])) ?></p>

        <?php $kh = $engine->keanggotaanHarga($hasil['harga']); ?>
        <p style="font-size:13px;color:#475569;">
          Keanggotaan harga:
          Murah <?= round(($kh['Murah'] ?? 0) * 100) ?>% ·
          Sedang <?= round(($kh['Sedang'] ?? 0) * 100) ?>% ·
          Mahal <?= round(($kh['Mahal'] ?? 0) * 100) ?>%
        </p>

        <h4>Aturan Aktif (Firing Strength α)</h4>
        <table>
          <tr><th>Kode</th><th>Kondisi IF</th><th>THEN</th><th>α</th></tr>
          <?php foreach ($hasil['aturan_aktif'] as $akt): ?>
          <tr>
            <td><strong><?= e($akt['kode']) ?></strong></td>
            <td><?= e(implode(' & ', $akt['if'])) ?></td>
            <td><?= e($akt['then']) ?></td>
            <td><?= number_format($akt['alpha'], 3, ',', '.') ?></td>
          </tr>
          <?php endforeach; ?>
        </table>
      <?php else: ?>
        <p style="color:#64748b;">Geser slider di samping atau klik tombol <strong>Hitung Harga & Tampilkan Grafik</strong> untuk melihat detail inferensi dan grafik.</p>
      <?php endif; ?>
    </div>
  </div>

  <?php if ($hasil): ?>
  <div class="card">
    <h3>📈 Visualisasi Inferensi</h3>
    <div class="grid-2">
      <div>
        <h4>Ukuran Panjang Cabai</h4>
        <?= Chart::kurvaInput($vars['panjang'], $hasil['input']['panjang']) ?>
      </div>
      <div>
        <h4>Tingkat Kesegaran</h4>
        <?= Chart::kurvaInput($vars['kesegaran'], $hasil['input']['kesegaran']) ?>
      </div>
      <div>
        <h4>Persentase Cacat / Bintik Hitam</h4>
        <?= Chart::kurvaInput($vars['cacat'], $hasil['input']['cacat']) ?>
      </div>
      <div>
        <h4>Hasil Agregasi & Centroid (Harga)</h4>
        <?= Chart::agregasi($vars['harga'], $hasil['agregasi'], $hasil['harga']) ?>
      </div>
    </div>
  </div>
  <?php endif; ?>
</div>
<script src="assets/app.js"></script>
</body>
</html>