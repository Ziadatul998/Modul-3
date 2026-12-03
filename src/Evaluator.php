<?php
declare(strict_types=1);

final class Evaluator
{
    public function __construct(private FuzzyEngine $engine)
    {
    }

    public static function bacaCsv(string $path): array
    {
        $rows = [];
        if (($fp = fopen($path, 'r')) !== false) {
            $header = fgetcsv($fp);
            while (($data = fgetcsv($fp)) !== false) {
                if (count($data) === count($header)) {
                    $rows[] = array_combine($header, $data);
                }
            }
            fclose($fp);
        }
        return $rows;
    }

    public function batch(array $kasus): array
    {
        $baris = [];
        $abs = $kuad = $pct = 0.0;
        $valid = 0;
        $aturanTerpakai = [];

        foreach ($kasus as $k) {
            try {
                $r = $this->engine->infer([
                    'panjang' => $k['panjang'],
                    'kesegaran' => $k['kesegaran'],
                    'cacat' => $k['cacat'],
                ]);
            } catch (InvalidArgumentException $e) {
                $baris[] = $k + ['prediksi' => null, 'error' => null, 'kategori' => '-', 'catatan' => $e->getMessage()];
                continue;
            }

            foreach ($r['aturan_aktif'] as $akt) {
                $aturanTerpakai[$akt['kode']] = true;
            }

            $selisih = $r['harga'] - (float)$k['harga_aktual'];
            $abs += abs($selisih);
            $kuad += $selisih ** 2;
            $pct += abs($selisih) / max(1.0, (float)$k['harga_aktual']) * 100;
            $valid++;

            $baris[] = $k + [
                'prediksi' => $r['harga'],
                'error' => $selisih,
                'kategori' => $r['kategori'],
                'catatan' => '',
            ];
        }

        $n = max(1, $valid);
        $urut = array_values(array_filter($baris, fn($b) => $b['prediksi'] !== null));
        usort($urut, fn($a, $b) => abs($b['error']) <=> abs($a['error']));
        $bias = $valid ? array_sum(array_column($urut, 'error')) / $valid : 0.0;

        return [
            'baris' => $baris,
            'n' => $valid,
            'mae' => $abs / $n,
            'rmse' => sqrt($kuad / $n),
            'mape' => $pct / $n,
            'bias' => $bias,
            'terbesar' => array_slice($urut, 0, 2),
            'aturan_terpakai' => count($aturanTerpakai),
        ];
    }
}