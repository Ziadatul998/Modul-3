<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/config.php';
foreach (glob(__DIR__ . '/../src/*.php') as $f) {
    require_once $f;
}

$engine = new FuzzyEngine(KnowledgeBase::muat(get_pdo()));

$gagal = 0;
echo "== 1. Black-Box Testing ==\n";
foreach (BlackBox::jalankan($engine) as $r) {
    printf("%-6s %-4s %s => %s\n", $r['id'], $r['lulus'] ? 'PASS' : 'FAIL', $r['skenario'], $r['aktual']);
    $gagal += $r['lulus'] ? 0 : 1;
}

echo "\n== 2. Nilai Acuan Python Praktikum 8 ==\n";
$acuanList = [
    [[4, 4.5, 30], 18945],
    [[7.5, 2.2, 14], 28444],
    [[11.5, 0.3, 3], 43907],
    [[8.3, 1.2, 9], 36402],
];
foreach ($acuanList as [$in, $acuan]) {
    $h = $engine->infer(['panjang' => $in[0], 'kesegaran' => $in[1], 'cacat' => $in[2]])['harga'];
    $ok = abs($h - $acuan) < 1.0;
    printf("%-4s (%s) %.3f vs %d\n", $ok ? 'PASS' : 'FAIL', implode('; ', $in), $h, $acuan);
    $gagal += $ok ? 0 : 1;
}

echo "\n== 3. Evaluasi Dataset (18 Kasus) ==\n";
$ev = new Evaluator($engine);
$r = $ev->batch(Evaluator::bacaCsv(__DIR__ . '/../data/test_cases.csv'));
printf("N=%d | MAE=Rp %.0f | RMSE=Rp %.0f | MAPE=%.2f%% | Bias=Rp %.0f\n", $r['n'], $r['mae'], $r['rmse'], $r['mape'], $r['bias']);

echo $gagal === 0 ? "\nSEMUA PENGUJIAN LULUS\n" : "\n$gagal PENGUJIAN GAGAL\n";
exit($gagal === 0 ? 0 : 1);