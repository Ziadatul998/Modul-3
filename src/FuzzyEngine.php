<?php
declare(strict_types=1);

final class FuzzyEngine
{
    public const INPUT = ['panjang', 'kesegaran', 'cacat'];
    public const LANGKAH_HARGA = 25.0;     // 1.401 titik semesta
    public const HARGA_CADANGAN = 32500.0;

    public function __construct(private array $kb)
    {
    }

    public static function trapmf(float $x, array $p): float
    {
        [$a, $b, $c, $d] = $p;
        $naik = $b > $a ? max(0.0, min(1.0, ($x - $a) / ($b - $a))) : ($x >= $a ? 1.0 : 0.0);
        $turun = $d > $c ? max(0.0, min(1.0, ($d - $x) / ($d - $c))) : ($x <= $d ? 1.0 : 0.0);
        return min($naik, $turun);
    }

    public function variabel(): array
    {
        return $this->kb['variabel'];
    }

    public function aturan(): array
    {
        return $this->kb['aturan'];
    }

    public function validasi(array $mentah): array
    {
        $bersih = [];
        $galat = [];
        foreach (self::INPUT as $k) {
            $v = $this->kb['variabel'][$k];
            $label = $v['nama'] . ' (' . $v['satuan'] . ')';
            $nilai = $mentah[$k] ?? null;
            if (is_string($nilai)) {
                $nilai = str_replace(',', '.', trim($nilai));
            }
            if ($nilai === null || $nilai === '' || !is_numeric($nilai) || !is_finite((float)$nilai)) {
                $galat[] = "{$label} wajib berupa angka.";
                continue;
            }
            $f = (float)$nilai;
            if ($f < $v['min'] || $f > $v['maks']) {
                $galat[] = sprintf('%s harus berada pada rentang %s hingga %s.', $label, self::fmt($v['min']), self::fmt($v['maks']));
                continue;
            }
            $bersih[$k] = $f;
        }
        return [$bersih, $galat];
    }

    public function fuzzifikasi(string $variabel, float $x): array
    {
        $hasil = [];
        foreach ($this->kb['variabel'][$variabel]['himpunan'] as $label => $p) {
            $hasil[$label] = self::trapmf($x, $p);
        }
        return $hasil;
    }

    public function infer(array $input): array
    {
        [$bersih, $galat] = $this->validasi($input);
        if ($galat) {
            throw new InvalidArgumentException(implode(' ', $galat));
        }

        $derajat = [];
        foreach (self::INPUT as $k) {
            $derajat[$k] = $this->fuzzifikasi($k, $bersih[$k]);
        }

        $alphaLabel = array_fill_keys(array_keys($this->kb['variabel']['harga']['himpunan']), 0.0);
        $aktif = [];
        foreach ($this->kb['aturan'] as $r) {
            $alpha = min(
                $derajat['panjang'][$r['if']['panjang']],
                $derajat['kesegaran'][$r['if']['kesegaran']],
                $derajat['cacat'][$r['if']['cacat']]
            );
            if ($alpha > 0.0) {
                $aktif[] = ['kode' => $r['kode'], 'if' => $r['if'], 'then' => $r['then'], 'alpha' => $alpha];
                $alphaLabel[$r['then']] = max($alphaLabel[$r['then']], $alpha);
            }
        }

        $h = $this->kb['variabel']['harga'];
        $z = [];
        $mu = [];
        $sumMu = 0.0;
        $sumZMu = 0.0;
        $n = (int)round(($h['maks'] - $h['min']) / self::LANGKAH_HARGA);

        for ($i = 0; $i <= $n; $i++) {
            $x = $h['min'] + $i * self::LANGKAH_HARGA;
            $m = 0.0;
            foreach ($h['himpunan'] as $label => $p) {
                if ($alphaLabel[$label] > 0.0) {
                    $m = max($m, min($alphaLabel[$label], self::trapmf($x, $p)));
                }
            }
            $z[] = $x;
            $mu[] = $m;
            $sumMu += $m;
            $sumZMu += $x * $m;
        }

        $fallback = $sumMu <= 0.0;
        $harga = $fallback ? self::HARGA_CADANGAN : $sumZMu / $sumMu;

        return [
            'input' => $bersih,
            'derajat' => $derajat,
            'aturan_aktif' => $aktif,
            'alpha_label' => $alphaLabel,
            'harga' => $harga,
            'kategori' => $this->kategori($harga, $alphaLabel),
            'fallback' => $fallback,
            'agregasi' => ['z' => $z, 'mu' => $mu],
        ];
    }

    private function kategori(float $harga, array $alphaLabel): string
    {
        $skor = [];
        foreach ($this->kb['variabel']['harga']['himpunan'] as $label => $p) {
            $skor[$label] = [round(self::trapmf($harga, $p), 3), $alphaLabel[$label]];
        }
        uasort($skor, fn($a, $b) => $b <=> $a);
        return (string)array_key_first($skor);
    }

    public function keanggotaanHarga(float $harga): array
    {
        $o = [];
        foreach ($this->kb['variabel']['harga']['himpunan'] as $label => $p) {
            $o[$label] = self::trapmf($harga, $p);
        }
        return $o;
    }

    public static function rekomendasi(string $kategori): string
    {
        return match ($kategori) {
            'Mahal' => 'Kualitas prima. Tawarkan ke pasar premium/supermarket dengan harga tinggi; kemas dan jaga rantai dingin.',
            'Sedang' => 'Kualitas menengah. Jual di harga pasar normal ke pengecer; segera jual agar kesegaran tidak turun lagi.',
            default => 'Kualitas rendah. Jual cepat ke pasar grosir/olahan (sambal, saus) pada harga di bawah rata-rata; sortir bagian yang masih layak.',
        };
    }

    public static function fmt(float $v): string
    {
        return rtrim(rtrim(number_format($v, 2, ',', '.'), '0'), ',');
    }

    public static function rupiah(float $v): string
    {
        return 'Rp ' . number_format(round($v), 0, ',', '.');
    }
}