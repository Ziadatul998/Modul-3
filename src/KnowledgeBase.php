<?php
declare(strict_types=1);

final class KnowledgeBase
{
    public static function muat(PDO $pdo): array
    {
        $variabel = [];
        foreach ($pdo->query('SELECT id, kode, nama, satuan, peran, semesta_min, semesta_maks FROM variabel ORDER BY id') as $v) {
            $variabel[$v['kode']] = [
                'id' => (int)$v['id'],
                'nama' => $v['nama'],
                'satuan' => $v['satuan'],
                'peran' => $v['peran'],
                'min' => (float)$v['semesta_min'],
                'maks' => (float)$v['semesta_maks'],
                'himpunan' => [],
            ];
        }

        $peta = [];
        $kodeById = array_column(
            array_map(fn($k, $v) => ['id' => $v['id'], 'k' => $k], array_keys($variabel), $variabel),
            'k',
            'id'
        );

        foreach ($pdo->query('SELECT id, variabel_id, label, a, b, c, d FROM himpunan ORDER BY variabel_id, urutan') as $h) {
            $kode = $kodeById[(int)$h['variabel_id']];
            $variabel[$kode]['himpunan'][$h['label']] = [(float)$h['a'], (float)$h['b'], (float)$h['c'], (float)$h['d']];
            $peta[(int)$h['id']] = $h['label'];
        }

        $aturan = [];
        foreach ($pdo->query('SELECT kode, panjang_id, kesegaran_id, cacat_id, harga_id FROM aturan ORDER BY id') as $r) {
            $aturan[] = [
                'kode' => $r['kode'],
                'if' => [
                    'panjang' => $peta[(int)$r['panjang_id']],
                    'kesegaran' => $peta[(int)$r['kesegaran_id']],
                    'cacat' => $peta[(int)$r['cacat_id']],
                ],
                'then' => $peta[(int)$r['harga_id']],
            ];
        }

        if (!isset($variabel['harga']) || !$aturan) {
            throw new RuntimeException('Basis pengetahuan kosong. Pastikan SQL sudah dijalankan di phpMyAdmin.');
        }

        return ['variabel' => $variabel, 'aturan' => $aturan];
    }
}