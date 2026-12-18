<?php
namespace App\Services;

use Illuminate\Support\HtmlString;

class LinearAlgebra
{
    private const EPS = 1e-9;

    public static function f($x): string
    {
        $x = (float) $x;
        if (abs($x) < self::EPS) return '0';
        if (abs($x - round($x)) < self::EPS) return (string) (int) round($x);

        for ($q = 2; $q <= 1000; $q++) {
            $p = $x * $q;
            if (abs($p - round($p)) < 1e-7) return ((int) round($p)) . '/' . $q;
        }
        return rtrim(rtrim(number_format($x, 4, '.', ''), '0'), '.');
    }

    public static function h($v): HtmlString
    {
        $s = is_string($v) ? $v : self::f($v);

        if (preg_match('/^(-?)(\d+)\/(\d+)$/', $s, $m)) {
            $minus = $m[1] ? '−' : '';
            return new HtmlString($minus . '<span class="fr"><i>' . $m[2] . '</i><i>' . $m[3] . '</i></span>');
        }
        return new HtmlString(e(str_replace('-', '−', $s)));
    }

    public static function cell($s): float
    {
        $s = trim(str_replace(',', '.', (string) $s));
        if ($s === '') {
            throw new \InvalidArgumentException('Semua sel harus diisi.');
        }

        $pecahan = '/^([+-]?\d+(?:\.\d+)?)\s*\/\s*([+-]?\d+(?:\.\d+)?)$/';
        if (preg_match($pecahan, $s, $m)) {
            if ((float) $m[2] == 0.0) {
                throw new \InvalidArgumentException('Penyebut pecahan tidak boleh 0.');
            }
            return (float) $m[1] / (float) $m[2];
        }

        if (!is_numeric($s)) {
            throw new \InvalidArgumentException("\"$s\" bukan angka. Contoh yang valid: 3, -2.5, 1/2.");
        }
        return (float) $s;
    }

    public static function read(array $raw, int $n): array
    {
        $A = [];
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $A[$i][$j] = self::cell($raw[$i][$j] ?? '');
            }
        }
        return $A;
    }

    private static function M(array $m, ?string $label = null, array $cls = [], ?int $sep = null): array
    {
        return ['m' => $m, 'label' => $label, 'cls' => $cls, 'sep' => $sep];
    }

    private static function S(string $t, ?string $text = null, ?string $eq = null, array $mats = []): array
    {
        return ['t' => $t, 'text' => $text, 'eq' => $eq, 'mats' => $mats];
    }

    private static function sub(string $i, string $j): string
    {
        $subskrip = ['0' => '₀', '1' => '₁', '2' => '₂', '3' => '₃', '4' => '₄',
                     '5' => '₅', '6' => '₆', '7' => '₇', '8' => '₈', '9' => '₉'];
        return strtr($i . $j, $subskrip);
    }

    private static function minorWork(array $M): string
    {
        $f = [self::class, 'f'];
        if (count($M) == 1) return $f($M[0][0]);

        [[$a, $b], [$c, $d]] = $M;
        return '(' . $f($a) . ')(' . $f($d) . ') − (' . $f($b) . ')(' . $f($c) . ') = ' . $f($a * $d - $b * $c);
    }

    // Minor: hapus baris i dan kolom j
    public static function minorMatrix(array $A, int $i, int $j): array
    {
        $out = [];
        foreach ($A as $r => $row) {
            if ($r == $i) continue;
            $out[] = array_values(array_filter($row, fn($c) => $c != $j, ARRAY_FILTER_USE_KEY));
        }
        return $out;
    }

    // Determinan: 1×1 = elemennya | 2×2 = ad − bc | n≥3 = Σ (−1)^(1+j) · a₁ⱼ · det(minor₁ⱼ)
    public static function detVal(array $A): float
    {
        $n = count($A);
        if ($n == 1) return $A[0][0];
        if ($n == 2) return $A[0][0] * $A[1][1] - $A[0][1] * $A[1][0];

        $s = 0.0;
        for ($j = 0; $j < $n; $j++) {
            $tanda = ($j % 2) ? -1 : 1;
            $s += $tanda * $A[0][$j] * self::detVal(self::minorMatrix($A, 0, $j));
        }
        return $s;
    }

    // Tanda kofaktor: (−1)^(i+j)
    private static function sign(int $i, int $j): int
    {
        return (($i + $j) % 2) ? -1 : 1;
    }

    // Perkalian matriks: Cᵢⱼ = Σ Aᵢₖ · Bₖⱼ
    private static function product(array $A, array $B): array
    {
        $n = count($A);
        $C = [];
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $C[$i][$j] = 0.0;
                for ($k = 0; $k < $n; $k++) {
                    $C[$i][$j] += $A[$i][$k] * $B[$k][$j];
                }
            }
        }
        return $C;
    }

    // Transpos: elemen (i,j) pindah ke (j,i)
    private static function transpose(array $A): array
    {
        $n = count($A);
        $T = [];
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $T[$j][$i] = $A[$i][$j];
            }
        }
        return $T;
    }

    public static function direct2(array $A): array
    {
        [[$a, $b], [$c, $d]] = $A;
        $f = [self::class, 'f'];

        // det = a·d − b·c
        $det = $a * $d - $b * $c;

        $substitusi = 'det(A) = (' . $f($a) . ')(' . $f($d) . ') − (' . $f($b) . ')(' . $f($c) . ")\n"
            . '       = ' . $f($a * $d) . ' − ' . $f($b * $c) . "\n"
            . '       = ' . $f($det);

        return ['det' => $det, 'steps' => [
            self::S('Matriks yang dihitung', null, null, [self::M($A, 'A')]),
            self::S(
                'Rumus langsung 2×2',
                'Kalikan diagonal utama (kiri-atas → kanan-bawah), lalu kurangi dengan hasil kali diagonal samping.',
                'det(A) = a·d − b·c',
                [self::M($A, null, ['0,0' => 'p1', '1,1' => 'p1', '0,1' => 'q1', '1,0' => 'q1'])]
            ),
            self::S('Substitusi angka', null, $substitusi),
        ]];
    }

    // Hasil kali 3 elemen sepanjang satu diagonal
    private static function diagonal(array $ext, array $cols, string $warna): array
    {
        $f = [self::class, 'f'];
        $hasil = 1;
        $faktor = [];
        $sel = [];

        foreach ($cols as $r => $c) {
            $hasil *= $ext[$r][$c];
            $faktor[] = $f($ext[$r][$c]);
            $sel["$r,$c"] = $warna;
        }
        return [$hasil, $sel, implode(' × ', $faktor) . ' = ' . $f($hasil)];
    }

    public static function sarrus(array $A): array
    {
        if (count($A) != 3) {
            throw new \InvalidArgumentException('Sarrus hanya untuk matriks 3×3.');
        }
        $f = [self::class, 'f'];

        // salin kolom 1 & 2 ke kanan
        $ext = array_map(fn($r) => [$r[0], $r[1], $r[2], $r[0], $r[1]], $A);

        $P = $Q = [];
        $warnaP = $warnaQ = [];
        $teksP = $teksQ = [];

        for ($k = 0; $k < 3; $k++) {
            [$hasil, $sel, $teks] = self::diagonal($ext, [$k, $k + 1, $k + 2], 'p' . ($k + 1));
            $P[] = $hasil; $warnaP += $sel; $teksP[] = $teks;

            [$hasil, $sel, $teks] = self::diagonal($ext, [$k + 2, $k + 1, $k], 'q' . ($k + 1));
            $Q[] = $hasil; $warnaQ += $sel; $teksQ[] = $teks;
        }

        // det = (jumlah diagonal ↘) − (jumlah diagonal ↙)
        $sp = array_sum($P);
        $sq = array_sum($Q);
        $det = $sp - $sq;

        return ['det' => $det, 'steps' => [
            self::S(
                'Tulis ulang dua kolom pertama di sebelah kanan',
                'Salin kolom 1 dan kolom 2 ke kanan matriks, sehingga terbentuk 3 diagonal ke kanan-bawah dan 3 diagonal ke kiri-bawah.',
                null,
                [self::M($ext, 'Matriks yang diperluas', [], 3)]
            ),
            self::S(
                'Jumlahkan 3 diagonal utama (↘)',
                'Kalikan angka di tiap diagonal hijau, lalu jumlahkan.',
                implode("\n", $teksP) . "\n─────────────\nΣ diagonal utama = " . $f($sp),
                [self::M($ext, null, $warnaP, 3)]
            ),
            self::S(
                'Jumlahkan 3 diagonal samping (↙)',
                'Kalikan angka di tiap diagonal merah muda, lalu jumlahkan.',
                implode("\n", $teksQ) . "\n─────────────\nΣ diagonal samping = " . $f($sq),
                [self::M($ext, null, $warnaQ, 3)]
            ),
            self::S(
                'Kurangkan',
                'Determinan = jumlah diagonal utama − jumlah diagonal samping.',
                'det(A) = ' . $f($sp) . ' − (' . $f($sq) . ') = ' . $f($det)
            ),
        ]];
    }

    public static function expansion(array $A, string $axis, int $idx): array
    {
        $n = count($A);
        $f = [self::class, 'f'];
        $row = $axis === 'baris';
        $nm = $row ? 'baris' : 'kolom';
        $ke = $idx + 1;

        $garis = [];
        for ($t = 0; $t < $n; $t++) {
            $garis[$row ? "$idx,$t" : "$t,$idx"] = 'line';
        }

        $steps = [self::S(
            "Pilih $nm ke-$ke",
            "Perluasan kofaktor boleh memakai baris atau kolom mana saja. Pilih yang banyak nol-nya supaya hitungan lebih ringan. Di sini dipilih $nm ke-$ke.",
            'det(A) = Σ  aᵢⱼ · Cᵢⱼ ,   Cᵢⱼ = (−1)^(i+j) · Mᵢⱼ',
            [self::M($A, 'A', $garis)]
        )];

        $sum = 0.0;
        $suku = [];

        for ($t = 0; $t < $n; $t++) {
            [$i, $j] = $row ? [$idx, $t] : [$t, $idx];

            // Mᵢⱼ = det(minor dari aᵢⱼ)
            $a  = $A[$i][$j];
            $Mm = self::minorMatrix($A, $i, $j);
            $mv = self::detVal($Mm);

            // Cᵢⱼ = (−1)^(i+j) · Mᵢⱼ ; suku = aᵢⱼ · Cᵢⱼ
            $sg   = self::sign($i, $j);
            $C    = $sg * $mv;
            $term = $a * $C;

            $coret = [];
            for ($r = 0; $r < $n; $r++) {
                for ($c = 0; $c < $n; $c++) {
                    if ($r == $i || $c == $j) $coret["$r,$c"] = 'x';
                }
            }
            $coret["$i,$j"] = 'sel';

            $id = self::sub((string) ($i + 1), (string) ($j + 1));
            $tandaTeks = $sg > 0 ? '+1' : '−1';
            $hitung = implode("\n", [
                "M$id = " . self::minorWork($Mm),
                'Tanda (−1)^(' . ($i + 1) . '+' . ($j + 1) . ') = ' . $tandaTeks,
                "C$id = ($tandaTeks)·(" . $f($mv) . ') = ' . $f($C),
                "Suku = a$id · C$id = (" . $f($a) . ')·(' . $f($C) . ') = ' . $f($term),
            ]);

            $steps[] = self::S(
                "Elemen a$id = " . $f($a),
                'Coret baris ke-' . ($i + 1) . ' dan kolom ke-' . ($j + 1) . " → sisanya adalah minor M$id.",
                $hitung,
                [self::M($A, 'A (dicoret)', $coret), self::M($Mm, "Minor M$id")]
            );

            // det = Σ aᵢⱼ · Cᵢⱼ
            $sum += $term;
            $suku[] = $term;
        }

        $tulisSuku = implode(' + ', array_map(fn($x) => '(' . $f($x) . ')', $suku));
        $steps[] = self::S('Jumlahkan semua suku', null, 'det(A) = ' . $tulisSuku . ' = ' . $f($sum));

        return ['det' => $sum, 'steps' => $steps];
    }

    public static function adjInverse(array $A): array
    {
        $n = count($A);
        $f = [self::class, 'f'];

        // invers hanya ada jika det(A) ≠ 0
        $det = self::detVal($A);
        $singular = abs($det) < self::EPS;

        $steps = [
            self::S('Matriks A', null, null, [self::M($A, 'A')]),
            self::S('Hitung det(A) terlebih dahulu', 'Invers hanya ada jika det(A) ≠ 0.', 'det(A) = ' . $f($det)),
        ];
        if ($singular) {
            $steps[] = self::S(
                'det(A) = 0 → matriks singular',
                'Rumus A⁻¹ = (1/det(A)) · adj(A) membutuhkan pembagian dengan det(A). Karena det(A) = 0, invers tidak ada. Adjoin tetap bisa dihitung, jadi lanjut di bawah.'
            );
        }

        // Mᵢⱼ = det(minor) ; Cᵢⱼ = (−1)^(i+j) · Mᵢⱼ
        $minor = $kofaktor = $tanda = [];
        $hitungMinor = [];
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $mm = self::minorMatrix($A, $i, $j);
                $mv = self::detVal($mm);
                $sg = self::sign($i, $j);

                $minor[$i][$j]    = $mv;
                $kofaktor[$i][$j] = $sg * $mv;
                $tanda[$i][$j]    = $sg > 0 ? '+' : '−';
                $hitungMinor[]    = 'M' . self::sub((string) ($i + 1), (string) ($j + 1)) . ' = ' . self::minorWork($mm);
            }
        }
        $steps[] = self::S(
            'Matriks minor',
            'Mᵢⱼ = determinan setelah baris i dan kolom j dicoret. Ada ' . ($n * $n) . ' minor yang harus dihitung.',
            implode("\n", $hitungMinor),
            [self::M($minor, 'Matriks minor')]
        );
        $steps[] = self::S(
            'Matriks kofaktor',
            'Kalikan tiap minor dengan tanda papan catur: Cᵢⱼ = (−1)^(i+j) · Mᵢⱼ.',
            null,
            [self::M($tanda, 'Tanda'), self::M($minor, 'Minor'), self::M($kofaktor, 'Kofaktor C')]
        );

        // adj(A) = Cᵀ
        $adj = self::transpose($kofaktor);
        $steps[] = self::S(
            'Adjoin = transpos matriks kofaktor',
            'Tukar baris dengan kolom: adj(A) = Cᵀ.',
            'adj(A) = Cᵀ',
            [self::M($kofaktor, 'C'), self::M($adj, 'adj(A)')]
        );

        // jalan pintas 2×2: adj [a b; c d] = [d −b; −c a]
        if ($n == 2) {
            [[$a, $b], [$c, $d]] = $A;
            $steps[] = self::S(
                'Jalan pintas khusus 2×2',
                'Untuk matriks 2×2, adjoin bisa langsung ditulis: tukar a dengan d, dan ubah tanda b dan c.',
                'adj [a b; c d] = [d −b; −c a]',
                [self::M([[$d, -$b], [-$c, $a]], 'adj(A)')]
            );
        }

        if ($singular) {
            return ['det' => $det, 'singular' => true, 'adj' => $adj, 'inv' => null, 'steps' => $steps];
        }

        // A⁻¹ = (1/det(A)) · adj(A)
        $inv = array_map(fn($r) => array_map(fn($v) => $v / $det, $r), $adj);
        $steps[] = self::S('Invers = (1/det) · adjoin', null, 'A⁻¹ = (1/' . $f($det) . ') · adj(A)', [self::M($inv, 'A⁻¹')]);

        // cek: A · A⁻¹ = I
        $cek = self::product($A, $inv);
        $steps[] = self::S(
            'Verifikasi: A · A⁻¹ = I',
            'Jika benar, hasil kali kedua matriks adalah matriks identitas.',
            null,
            [self::M($A, 'A'), self::M($inv, 'A⁻¹'), self::M($cek, 'A · A⁻¹')]
        );

        return ['det' => $det, 'singular' => false, 'adj' => $adj, 'inv' => $inv, 'steps' => $steps];
    }
}
