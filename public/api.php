<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/KnowledgeBase.php';
require_once __DIR__ . '/../src/FuzzyEngine.php';

$t0 = microtime(true);
try {
    $engine = new FuzzyEngine(KnowledgeBase::muat(get_pdo()));
    $res = $engine->infer([
        'panjang' => $_GET['panjang'] ?? '',
        'kesegaran' => $_GET['kesegaran'] ?? '',
        'cacat' => $_GET['cacat'] ?? '',
    ]);
    $ms = round((microtime(true) - $t0) * 1000, 2);
    echo json_encode([
        'ok' => true,
        'harga' => round($res['harga'], 2),
        'harga_teks' => FuzzyEngine::rupiah($res['harga']),
        'kategori' => $res['kategori'],
        'aturan_aktif' => count($res['aturan_aktif']),
        'ms' => $ms,
    ]);
} catch (InvalidArgumentException $e) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'pesan' => $e->getMessage()]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'pesan' => 'Kesalahan server internal.']);
}