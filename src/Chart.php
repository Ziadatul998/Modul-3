<?php
declare(strict_types=1);

final class Chart
{
    public static function kurvaInput(array $var, float $nilaiX): string
    {
        $w = 420; $h = 200; $pad = 35;
        $gw = $w - 2 * $pad; $gh = $h - 2 * $pad;
        $min = $var['min']; $maks = $var['maks'];
        $colors = ['#15803d', '#d97706', '#be123c'];

        $svg = "<svg viewBox='0 0 $w $h' class='chart-svg'>";
        for ($i = 0; $i <= 4; $i++) {
            $y = $pad + ($gh * $i / 4);
            $val = number_format(1 - $i * 0.25, 2, ',', '');
            $svg .= "<line x1='$pad' y1='$y' x2='" . ($w - $pad) . "' y2='$y' stroke='#e5e7eb'/>";
            $svg .= "<text x='" . ($pad - 5) . "' y='" . ($y + 4) . "' font-size='10' text-anchor='end' fill='#6b7280'>$val</text>";
        }

        $idx = 0;
        foreach ($var['himpunan'] as $label => $p) {
            $pts = [];
            for ($s = 0; $s <= 100; $s++) {
                $xVal = $min + ($maks - $min) * ($s / 100);
                $mu = FuzzyEngine::trapmf($xVal, $p);
                $px = $pad + ($s / 100) * $gw;
                $py = $pad + (1 - $mu) * $gh;
                $pts[] = round($px, 1) . ',' . round($py, 1);
            }
            $c = $colors[$idx % 3];
            $svg .= "<polyline fill='none' stroke='$c' stroke-width='2' points='" . implode(' ', $pts) . "'/>";
            $lx = $pad + $idx * 110;
            $svg .= "<rect x='$lx' y='8' width='10' height='10' fill='$c'/><text x='" . ($lx + 14) . "' y='17' font-size='11' fill='#374151'>" . e($label) . "</text>";
            $idx++;
        }

        $ix = $pad + (($nilaiX - $min) / ($maks - $min)) * $gw;
        $svg .= "<line x1='$ix' y1='$pad' x2='$ix' y2='" . ($h - $pad) . "' stroke='#111827' stroke-dasharray='4,3' stroke-width='1.5'/>";
        $svg .= "<text x='" . ($w / 2) . "' y='" . ($h - 8) . "' font-size='11' text-anchor='middle' fill='#4b5563'>" . e($var['satuan']) . "</text>";
        $svg .= "</svg>";
        return $svg;
    }

    public static function agregasi(array $varHarga, array $agregasi, float $centroid): string
    {
        $w = 420; $h = 200; $pad = 35;
        $gw = $w - 2 * $pad; $gh = $h - 2 * $pad;
        $min = $varHarga['min']; $maks = $varHarga['maks'];

        $svg = "<svg viewBox='0 0 $w $h' class='chart-svg'>";
        for ($i = 0; $i <= 4; $i++) {
            $y = $pad + ($gh * $i / 4);
            $svg .= "<line x1='$pad' y1='$y' x2='" . ($w - $pad) . "' y2='$y' stroke='#e5e7eb'/>";
        }

        $poly = ["$pad," . ($h - $pad)];
        $count = count($agregasi['z']);
        for ($i = 0; $i < $count; $i += 4) {
            $px = $pad + (($agregasi['z'][$i] - $min) / ($maks - $min)) * $gw;
            $py = $pad + (1 - $agregasi['mu'][$i]) * $gh;
            $poly[] = round($px, 1) . ',' . round($py, 1);
        }
        $poly[] = ($w - $pad) . "," . ($h - $pad);
        $svg .= "<polygon points='" . implode(' ', $poly) . "' fill='rgba(99, 102, 241, 0.25)' stroke='#4f46e5' stroke-width='2'/>";

        $cx = $pad + (($centroid - $min) / ($maks - $min)) * $gw;
        $svg .= "<line x1='$cx' y1='$pad' x2='$cx' y2='" . ($h - $pad) . "' stroke='#111827' stroke-dasharray='4,3' stroke-width='1.5'/>";
        $svg .= "<text x='" . min($w - 110, $cx + 5) . "' y='" . ($pad + 14) . "' font-size='11' font-weight='bold' fill='#111827'>Centroid: " . FuzzyEngine::rupiah($centroid) . "</text>";
        $svg .= "<text x='" . ($w / 2) . "' y='" . ($h - 8) . "' font-size='11' text-anchor='middle' fill='#4b5563'>Rp/kg (15.000 - 50.000)</text>";
        $svg .= "</svg>";
        return $svg;
    }
}