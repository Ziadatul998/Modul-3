<?php
declare(strict_types=1);

final class BlackBox
{
    public static function jalankan(FuzzyEngine $engine): array
    {
        $skenario = [
            ['TC-01', 'Batas bawah semesta', ['panjang' => 0, 'kesegaran' => 0, 'cacat' => 0], 'Harga Sedang (22rb-38rb)', fn($r) => $r['harga'] >= 22000 && $r['harga'] <= 38000],
            ['TC-02', 'Batas atas semesta', ['panjang' => 14, 'kesegaran' => 7, 'cacat' => 50], 'Harga Murah (<= 25rb)', fn($r) => $r['harga'] <= 25000],
            ['TC-03', 'Kualitas prima', ['panjang' => 12, 'kesegaran' => 0.3, 'cacat' => 2], 'Harga Mahal (>= 40rb)', fn($r) => $r['harga'] >= 40000],
            ['TC-04', 'Kualitas sangat buruk', ['panjang' => 3, 'kesegaran' => 5, 'cacat' => 35], 'Harga Murah (<= 22rb)', fn($r) => $r['harga'] <= 22000],
            ['TC-05', 'Kualitas menengah', ['panjang' => 7, 'kesegaran' => 1.5, 'cacat' => 16], 'Harga Sedang (25rb-35rb)', fn($r) => $r['harga'] >= 25000 && $r['harga'] <= 35000],
            ['TC-06', 'Besar & mulus tapi layu', ['panjang' => 11, 'kesegaran' => 4, 'cacat' => 5], 'Tidak Mahal (<= 35rb)', fn($r) => $r['harga'] <= 35000],
            ['TC-07', 'Segar tapi cacat banyak', ['panjang' => 3, 'kesegaran' => 0.3, 'cacat' => 35], 'Harga Murah (<= 25rb)', fn($r) => $r['harga'] <= 25000],
            ['TC-08', 'Input negatif (panjang -1)', ['panjang' => -1, 'kesegaran' => 1, 'cacat' => 10], 'Ditolak + pesan galat', null],
            ['TC-09', 'Melebihi batas (kesegaran 8)', ['panjang' => 8, 'kesegaran' => 8, 'cacat' => 10], 'Ditolak + pesan galat', null],
            ['TC-10', 'Melebihi batas (cacat 60%)', ['panjang' => 7, 'kesegaran' => 1, 'cacat' => 60], 'Ditolak + pesan galat', null],
            ['TC-11', 'BVA: tepat di atas batas panjang', ['panjang' => 14.01, 'kesegaran' => 1, 'cacat' => 10], 'Ditolak + pesan galat', null],
            ['TC-12', 'Input bukan angka', ['panjang' => 'abc', 'kesegaran' => 1, 'cacat' => 10], 'Ditolak + pesan galat', null],
            ['TC-13', 'Input kosong', ['panjang' => '', 'kesegaran' => '', 'cacat' => ''], 'Ditolak + pesan galat', null],
            ['TC-14', 'Desimal berkoma', ['panjang' => '7,5', 'kesegaran' => '2,2', 'cacat' => '14'], 'Diterima ≈ Rp 28.444', fn($r) => abs($r['harga'] - 28444) < 5],
        ];

        $hasil = [];
        foreach ($skenario as [$id, $nama, $in, $harap, $cek]) {
            try {
                $r = $engine->infer($in);
                $aktual = FuzzyEngine::rupiah($r['harga']) . ' (' . $r['kategori'] . ')';
                $lulus = $cek !== null && $cek($r);
            } catch (InvalidArgumentException $e) {
                $aktual = 'Ditolak: ' . $e->getMessage();
                $lulus = ($cek === null);
            }
            $hasil[] = [
                'id' => $id,
                'skenario' => $nama,
                'input' => implode('; ', array_map(fn($v) => $v === '' ? '(kosong)' : (string)$v, $in)),
                'diharapkan' => $harap,
                'aktual' => $aktual,
                'lulus' => $lulus,
            ];
        }

        // TC-15: Uji Monotonik
        $h1 = $engine->infer(['panjang' => 8, 'kesegaran' => 1, 'cacat' => 5])['harga'];
        $h2 = $engine->infer(['panjang' => 8, 'kesegaran' => 1, 'cacat' => 30])['harga'];
        $hasil[] = [
            'id' => 'TC-15',
            'skenario' => 'Monotonik: cacat naik, harga turun',
            'input' => '8;1;5 vs 8;1;30',
            'diharapkan' => 'Harga(5%) > Harga(30%)',
            'aktual' => FuzzyEngine::rupiah($h1) . ' > ' . FuzzyEngine::rupiah($h2),
            'lulus' => $h1 > $h2,
        ];

        return $hasil;
    }
}