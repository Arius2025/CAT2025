<?php

namespace App\Services;

use App\Models\Soal;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FiguralGeneratorService
{
    protected array $palette = [
        'ink' => '#0F172A',
        'accent' => '#1D4ED8',
        'muted' => '#94A3B8',
        'fillLight' => '#E2E8F0',
        'bg' => '#FFFFFF',
    ];

    /**
     * Generate a batch of TIU Figural questions with deterministic SVG graphics.
     */
    public function generateBatch(string $patternType, int $count = 5, ?int $examModeId = null): array
    {
        $created = [];
        $count = max(1, min(30, $count));
        // Standar SSCASN CAT 2027 (KepmenPAN-RB No. 674/2026): Penalaran Matriks 3x3, Serial Gambar, Analogi Gambar
        $types = ['penalaran_matriks', 'serial_rotasi', 'analogi_figural'];

        for ($i = 0; $i < $count; $i++) {
            $chosenType = $patternType === 'mixed'
                ? $types[$i % count($types)]
                : $patternType;

            $soal = match ($chosenType) {
                'penalaran_matriks' => $this->buildPenalaranMatriks($examModeId),
                'ketidaksamaan' => $this->buildKetidaksamaan($examModeId),
                'analogi_figural' => $this->buildAnalogi($examModeId),
                'pencerminan' => $this->buildPencerminan($examModeId),
                default => $this->buildSerialRotasi($examModeId),
            };

            if ($soal) {
                $created[] = $soal;
            }
        }

        return $created;
    }

    /**
     * 0. Penalaran Matriks 3x3 (Format Baru Resmi KepmenPAN-RB No. 674/2026)
     * Aturan deterministik:
     * - Distribusi Latin Square 3 bentuk berbeda di setiap baris & kolom
     * - Rotasi konsisten antar kolom (+90 atau -90 derajat per kolom)
     * - Penambahan jumlah titik 1 -> 2 -> 3 dari kolom kiri ke kanan
     * - Pergantian arsiran pola papan catur (baris + kolom genap/ganjil)
     */
    protected function buildPenalaranMatriks(?int $examModeId): Soal
    {
        $allShapes = ['arrow', 'lshape', 'tri_dot', 'sector', 'flag', 'asymmetric_hook'];
        shuffle($allShapes);
        $shapes = array_slice($allShapes, 0, 3);

        $stepAngle = [90, -90][array_rand([90, -90])];
        $baseAngle = [0, 90, 180][array_rand([0, 90, 180])];

        $grid = [];
        for ($r = 0; $r < 3; $r++) {
            $rowCells = [];
            for ($c = 0; $c < 3; $c++) {
                if ($r === 2 && $c === 2) {
                    $rowCells[] = null;
                    continue;
                }
                $shape = $shapes[($r + $c) % 3];
                $angle = ($baseAngle + $c * $stepAngle + 360) % 360;
                $dots = 1 + $c;
                $altFill = (($r + $c) % 2 === 1);
                $rowCells[] = $this->renderMotif($shape, $angle, false, $dots, $altFill);
            }
            $grid[] = $rowCells;
        }

        // Jawaban benar untuk sel (2,2): shape index (2+2)%3 = 1, col=2, dots=3, altFill=(4%2===1)=false
        $ansShape = $shapes[1];
        $ansAngle = ($baseAngle + 2 * $stepAngle + 360) % 360;
        $ansDots = 3;
        $ansAltFill = false;

        $correctInner = $this->renderMotif($ansShape, $ansAngle, false, $ansDots, $ansAltFill);

        $distractors = [
            $this->renderMotif($shapes[0], $ansAngle, false, $ansDots, $ansAltFill),
            $this->renderMotif($ansShape, ($ansAngle + 90) % 360, false, $ansDots, $ansAltFill),
            $this->renderMotif($ansShape, $ansAngle, false, $ansDots, true),
            $this->renderMotif($ansShape, $ansAngle, false, 2, $ansAltFill),
        ];

        $promptSvg = $this->wrapMatrixSvg($grid);
        $soalImgPath = $this->storeSvg($promptSvg, 'fig_mat');

        $options = $this->shuffleOptions($correctInner, $distractors);
        $rotDesc = $stepAngle > 0 ? '90 derajat searah jarum jam' : '90 derajat berlawanan arah jarum jam';

        return $this->persistSoal([
            'kategori' => 'TIU',
            'standar_tahun' => 2027,
            'sub_topik' => 'TIU Figural - Penalaran Matriks 3x3',
            'exam_mode_id' => $examModeId,
            'teks_soal' => 'Perhatikan pola hubungan baris dan kolom pada matriks 3x3 berikut. Pilihlah gambar yang paling tepat untuk melengkapi kotak tanda tanya (?) di pojok kanan bawah.',
            'gambar_path' => $soalImgPath,
            'pembahasan' => "Setiap baris dan kolom memuat tepat 3 bentuk dasar yang berbeda tanpa pengulangan. Dari kolom kiri ke kanan, bangun berotasi {$rotDesc}, jumlah titik bertambah berturut-turut menjadi 1, 2, dan 3 titik, serta warna arsiran berganti secara selang-seling. Dengan menerapkan seluruh aturan tersebut pada sel baris ke-3 kolom ke-3, jawaban yang tepat adalah opsi {$options['correct_letter']}.",
        ], $options);
    }

    /**
     * 1. Serial Gambar: Rotasi konsisten + penambahan titik/elemen
     */
    protected function buildSerialRotasi(?int $examModeId): Soal
    {
        $stepAngles = [45, 90, -90, 135];
        $stepAngle = $stepAngles[array_rand($stepAngles)];
        $startAngle = [0, 45, 90, 180][array_rand([0, 45, 90, 180])];
        $shapeKind = ['arrow', 'lshape', 'tri_dot', 'sector'][array_rand(['arrow', 'lshape', 'tri_dot', 'sector'])];
        $dotStep = rand(0, 1); // 0 = constant dots, 1 = +1 dot per step
        $startDots = rand(1, 2);

        $panels = [];
        for ($p = 0; $p < 4; $p++) {
            $angle = ($startAngle + $p * $stepAngle + 360) % 360;
            $dots = $startDots + ($dotStep * $p);
            $panels[] = $this->renderMotif($shapeKind, $angle, false, $dots, $p % 2 === 1);
        }

        // Panel 5 (Correct)
        $ansAngle = ($startAngle + 4 * $stepAngle + 360) % 360;
        $ansDots = $startDots + ($dotStep * 4);
        $ansAltFill = (4 % 2 === 1);
        $correctInner = $this->renderMotif($shapeKind, $ansAngle, false, $ansDots, $ansAltFill);

        // 4 Distinct Distractors
        $distractors = [
            $this->renderMotif($shapeKind, ($ansAngle + 90) % 360, false, $ansDots, $ansAltFill),
            $this->renderMotif($shapeKind, ($ansAngle + 180) % 360, false, $ansDots, $ansAltFill),
            $this->renderMotif($shapeKind, $ansAngle, true, $ansDots, $ansAltFill), // mirrored
            $this->renderMotif($shapeKind, ($ansAngle + 45) % 360, false, max(1, $ansDots - 1), !$ansAltFill),
        ];

        $promptSvg = $this->wrapSequenceSvg($panels);
        $soalImgPath = $this->storeSvg($promptSvg, 'fig_seq');

        $options = $this->shuffleOptions($correctInner, $distractors);
        $angleDesc = $stepAngle > 0 ? "searah jarum jam sebesar {$stepAngle}°" : "berlawanan arah jarum jam sebesar " . abs($stepAngle) . "°";
        $dotDesc = $dotStep ? " dan jumlah titik bertambah +1 di setiap langkah (menjadi {$ansDots} titik)" : "";

        return $this->persistSoal([
            'kategori' => 'TIU',
            'standar_tahun' => 2027,
            'sub_topik' => 'TIU Figural - Serial Gambar',
            'exam_mode_id' => $examModeId,
            'teks_soal' => 'Perhatikan pola perubahan gambar dari kiri ke kanan pada deret berikut. Pilihlah gambar yang paling tepat untuk mengisi kotak tanda tanya (?) selanjutnya.',
            'gambar_path' => $soalImgPath,
            'pembahasan' => "Pada setiap langkah, elemen utama berotasi {$angleDesc} serta mengalami pergantian arsiran selang-seling{$dotDesc}. Oleh karena itu, gambar yang tepat pada posisi ke-5 adalah opsi {$options['correct_letter']}.",
        ], $options);
    }

    /**
     * 2. Ketidaksamaan Gambar: 4 gambar identik secara kiralitas (hanya dirotasi), 1 gambar dicerminkan/berbeda
     */
    protected function buildKetidaksamaan(?int $examModeId): Soal
    {
        $shapeKind = ['lshape', 'flag', 'tri_dot', 'asymmetric_hook'][array_rand(['lshape', 'flag', 'tri_dot', 'asymmetric_hook'])];
        $angles = [0, 75, 160, 250];
        shuffle($angles);

        $normalItems = [];
        foreach ($angles as $ang) {
            $normalItems[] = $this->renderMotif($shapeKind, $ang, false, 2, false);
        }

        // Odd one out: mirrored (flipped chirality)
        $oddAngle = [30, 120, 210, 300][array_rand([30, 120, 210, 300])];
        $oddItem = $this->renderMotif($shapeKind, $oddAngle, true, 2, false);

        $options = $this->shuffleOptions($oddItem, $normalItems);

        return $this->persistSoal([
            'kategori' => 'TIU',
            'standar_tahun' => 2027,
            'sub_topik' => 'TIU Figural - Ketidaksamaan',
            'exam_mode_id' => $examModeId,
            'teks_soal' => 'Manakah di antara lima gambar berikut yang TIDAK memiliki kesamaan pola / bentuk dasar dengan empat gambar lainnya?',
            'gambar_path' => null,
            'pembahasan' => "Empat gambar lainnya merupakan bangun yang sama persis dan hanya mengalami rotasi (perputaran) pada bidang datar. Sedangkan opsi {$options['correct_letter']} merupakan hasil pencerminan (terbalik arah kiralitasnya) sehingga tidak dapat berimpit hanya dengan rotasi.",
        ], $options);
    }

    /**
     * 3. Analogi Gambar: A : B = C : ?
     */
    protected function buildAnalogi(?int $examModeId): Soal
    {
        $shapeA = ['arrow', 'lshape', 'tri_dot'][array_rand(['arrow', 'lshape', 'tri_dot'])];
        $shapeC = ['sector', 'flag', 'asymmetric_hook'][array_rand(['sector', 'flag', 'asymmetric_hook'])];

        $rotDelta = [90, 180][array_rand([90, 180])];
        $flip = rand(0, 1) === 1;
        $invertFill = true;

        $startA = [0, 90][array_rand([0, 90])];
        $startC = [45, 135][array_rand([45, 135])];

        $svgA = $this->renderMotif($shapeA, $startA, false, 1, false);
        $svgB = $this->renderMotif($shapeA, ($startA + $rotDelta) % 360, $flip, 2, $invertFill);

        $svgC = $this->renderMotif($shapeC, $startC, false, 1, false);
        $svgD = $this->renderMotif($shapeC, ($startC + $rotDelta) % 360, $flip, 2, $invertFill);

        $distractors = [
            $this->renderMotif($shapeC, ($startC + $rotDelta) % 360, !$flip, 2, $invertFill),
            $this->renderMotif($shapeC, ($startC + $rotDelta + 90) % 360, $flip, 2, $invertFill),
            $this->renderMotif($shapeC, $startC, $flip, 1, !$invertFill),
            $this->renderMotif($shapeC, ($startC + 270) % 360, !$flip, 3, false),
        ];

        $promptSvg = $this->wrapAnalogySvg($svgA, $svgB, $svgC);
        $soalImgPath = $this->storeSvg($promptSvg, 'fig_ana');

        $options = $this->shuffleOptions($svgD, $distractors);
        $flipText = $flip ? 'pencerminan horizontal, ' : '';

        return $this->persistSoal([
            'kategori' => 'TIU',
            'standar_tahun' => 2027,
            'sub_topik' => 'TIU Figural - Analogi Gambar',
            'exam_mode_id' => $examModeId,
            'teks_soal' => 'Perhatikan pasangan gambar pertama (kiri) untuk menemukan aturan perubahannya, lalu terapkan aturan yang sama pada gambar di sebelah kanan untuk menggantikan tanda tanya (?).',
            'gambar_path' => $soalImgPath,
            'pembahasan' => "Transformasi dari gambar pertama ke kedua meliputi rotasi {$rotDelta}° searah jarum jam, {$flipText}perubahan arsiran elemen, dan penambahan 1 titik penanda. Menerapkan aturan yang sama pada pasangan kanan menghasilkan opsi {$options['correct_letter']}.",
        ], $options);
    }

    /**
     * 4. Pencerminan / Refleksi Spasial
     */
    protected function buildPencerminan(?int $examModeId): Soal
    {
        $shapeKind = ['lshape', 'flag', 'asymmetric_hook', 'tri_dot'][array_rand(['lshape', 'flag', 'asymmetric_hook', 'tri_dot'])];
        $angle = [0, 30, 45, 90, 135][array_rand([0, 30, 45, 90, 135])];
        $dots = rand(1, 3);

        $origInner = $this->renderMotif($shapeKind, $angle, false, $dots, false);
        // Horizontal mirror across vertical line: flip = true and mirror angle = (360 - angle) % 360
        $mirroredAngle = (360 - $angle) % 360;
        $correctInner = $this->renderMotif($shapeKind, $mirroredAngle, true, $dots, false);

        $distractors = [
            $this->renderMotif($shapeKind, $angle, false, $dots, false), // unflipped
            $this->renderMotif($shapeKind, ($mirroredAngle + 90) % 360, true, $dots, false),
            $this->renderMotif($shapeKind, ($angle + 180) % 360, false, $dots, false),
            $this->renderMotif($shapeKind, ($mirroredAngle + 180) % 360, true, $dots, true),
        ];

        $promptSvg = $this->wrapMirrorSvg($origInner);
        $soalImgPath = $this->storeSvg($promptSvg, 'fig_mir');

        $options = $this->shuffleOptions($correctInner, $distractors);

        return $this->persistSoal([
            'kategori' => 'TIU',
            'standar_tahun' => 2027,
            'sub_topik' => 'TIU Figural - Pencerminan',
            'exam_mode_id' => $examModeId,
            'teks_soal' => 'Tentukan hasil pencerminan (refleksi) yang tepat dari gambar di sebelah kiri terhadap garis cermin vertikal putus-putus.',
            'gambar_path' => $soalImgPath,
            'pembahasan' => "Pada pencerminan terhadap sumbu vertikal, bagian yang dekat dengan cermin tetap berada di dekat cermin dengan arah kiri-kanan berbalik secara simetris. Hasil refleksi yang presisi adalah opsi {$options['correct_letter']}.",
        ], $options);
    }

    /**
     * Render a crisp geometric motif inside a 100x100 coordinate space.
     */
    protected function renderMotif(string $kind, int $angle, bool $mirror, int $dots, bool $altFill): string
    {
        $stroke = $this->palette['ink'];
        $fill = $altFill ? $this->palette['accent'] : $this->palette['fillLight'];
        $dotColor = $altFill ? '#FFFFFF' : $this->palette['ink'];

        $transform = "translate(50,50) rotate({$angle})";
        if ($mirror) {
            $transform .= " scale(-1, 1)";
        }

        $body = match ($kind) {
            'arrow' => "<polygon points='0,-34 22,-6 9,-6 9,30 -9,30 -9,-6 -22,-6' fill='{$fill}' stroke='{$stroke}' stroke-width='3' stroke-linejoin='round'/>"
                     . "<circle cx='18' cy='20' r='5' fill='{$this->palette['accent']}' stroke='{$stroke}' stroke-width='2'/>",
            'lshape' => "<path d='M-22,-30 L-4,-30 L-4,12 L24,12 L24,28 L-22,28 Z' fill='{$fill}' stroke='{$stroke}' stroke-width='3' stroke-linejoin='round'/>"
                      . "<rect x='8' y='-26' width='12' height='12' rx='2' fill='{$this->palette['accent']}' stroke='{$stroke}' stroke-width='2'/>",
            'flag' => "<line x1='-18' y1='-32' x2='-18' y2='32' stroke='{$stroke}' stroke-width='4' stroke-linecap='round'/>"
                    . "<polygon points='-18,-30 24,-16 -18,-2' fill='{$fill}' stroke='{$stroke}' stroke-width='3' stroke-linejoin='round'/>"
                    . "<circle cx='10' cy='18' r='6' fill='{$this->palette['accent']}' stroke='{$stroke}' stroke-width='2'/>",
            'sector' => "<path d='M0,0 L0,-30 A30,30 0 1,1 -30,0 Z' fill='{$fill}' stroke='{$stroke}' stroke-width='3' stroke-linejoin='round'/>"
                      . "<circle cx='-16' cy='-16' r='6' fill='{$this->palette['accent']}' stroke='{$stroke}' stroke-width='2'/>",
            'tri_dot' => "<polygon points='0,-32 28,24 -28,24' fill='{$fill}' stroke='{$stroke}' stroke-width='3' stroke-linejoin='round'/>"
                       . "<rect x='-24' y='-24' width='10' height='10' fill='{$this->palette['accent']}' stroke='{$stroke}' stroke-width='2'/>",
            default => "<path d='M-20,-28 L18,-28 L18,-10 L-4,-10 L-4,26 L-20,26 Z' fill='{$fill}' stroke='{$stroke}' stroke-width='3' stroke-linejoin='round'/>"
                     . "<circle cx='16' cy='18' r='7' fill='{$this->palette['accent']}' stroke='{$stroke}' stroke-width='2'/>",
        };

        $dotSvg = '';
        $dots = max(0, min(5, $dots));
        for ($d = 0; $d < $dots; $d++) {
            $cx = -((($dots - 1) * 10) / 2) + ($d * 10);
            $dotSvg .= "<circle cx='{$cx}' cy='38' r='3.2' fill='{$dotColor}' stroke='{$stroke}' stroke-width='1.5'/>";
        }

        return "<g transform='{$transform}'>{$body}</g>{$dotSvg}";
    }

    protected function wrapOptionSvg(string $inner): string
    {
        return "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100' width='160' height='160'>"
             . "<rect x='2' y='2' width='96' height='96' rx='10' fill='#FFFFFF' stroke='#CBD5E1' stroke-width='2'/>"
             . $inner
             . "</svg>";
    }

    protected function wrapMatrixSvg(array $grid): string
    {
        $size = 332;
        $out = "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 {$size} {$size}' width='100%'>";
        $out .= "<rect x='0' y='0' width='{$size}' height='{$size}' rx='12' fill='#F8FAFC' stroke='#CBD5E1' stroke-width='1.5'/>";

        for ($r = 0; $r < 3; $r++) {
            for ($c = 0; $c < 3; $c++) {
                $x = 12 + ($c * 104);
                $y = 12 + ($r * 104);
                $cell = $grid[$r][$c] ?? null;

                $out .= "<g transform='translate({$x}, {$y})'>";
                if ($cell === null) {
                    $out .= "<rect x='0' y='0' width='100' height='100' rx='8' fill='#EFF6FF' stroke='#1D4ED8' stroke-width='2' stroke-dasharray='5,4'/>";
                    $out .= "<text x='50' y='62' font-family='sans-serif' font-size='34' font-weight='bold' fill='#1D4ED8' text-anchor='middle'>?</text>";
                } else {
                    $out .= "<rect x='0' y='0' width='100' height='100' rx='8' fill='#FFFFFF' stroke='#94A3B8' stroke-width='1.5'/>";
                    $out .= $cell;
                }
                $out .= "</g>";
            }
        }

        $out .= "</svg>";
        return $out;
    }

    protected function wrapSequenceSvg(array $panels): string
    {
        $width = 560;
        $height = 124;
        $out = "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 {$width} {$height}' width='100%'>";
        $out .= "<rect x='0' y='0' width='{$width}' height='{$height}' rx='10' fill='#F8FAFC' stroke='#CBD5E1' stroke-width='1.5'/>";

        for ($i = 0; $i < 4; $i++) {
            $x = 12 + ($i * 108);
            $out .= "<g transform='translate({$x}, 12)'>";
            $out .= "<rect x='0' y='0' width='96' height='100' rx='8' fill='#FFFFFF' stroke='#94A3B8' stroke-width='1.5'/>";
            $out .= $panels[$i];
            $out .= "</g>";
            $arrowX = $x + 101;
            $out .= "<text x='{$arrowX}' y='66' font-family='sans-serif' font-size='14' font-weight='bold' fill='#64748B' text-anchor='middle'>→</text>";
        }

        // Panel 5: Question Mark
        $out .= "<g transform='translate(444, 12)'>";
        $out .= "<rect x='0' y='0' width='100' height='100' rx='8' fill='#EFF6FF' stroke='#1D4ED8' stroke-width='2' stroke-dasharray='5,4'/>";
        $out .= "<text x='50' y='62' font-family='sans-serif' font-size='34' font-weight='bold' fill='#1D4ED8' text-anchor='middle'>?</text>";
        $out .= "</g></svg>";

        return $out;
    }

    protected function wrapAnalogySvg(string $svgA, string $svgB, string $svgC): string
    {
        $width = 490;
        $height = 124;
        $out = "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 {$width} {$height}' width='100%'>";
        $out .= "<rect x='0' y='0' width='{$width}' height='{$height}' rx='10' fill='#F8FAFC' stroke='#CBD5E1' stroke-width='1.5'/>";

        $boxes = [
            ['x' => 12, 'inner' => $svgA],
            ['x' => 132, 'inner' => $svgB],
            ['x' => 264, 'inner' => $svgC],
        ];

        foreach ($boxes as $b) {
            $out .= "<g transform='translate({$b['x']}, 12)'>";
            $out .= "<rect x='0' y='0' width='96' height='100' rx='8' fill='#FFFFFF' stroke='#94A3B8' stroke-width='1.5'/>";
            $out .= $b['inner'];
            $out .= "</g>";
        }

        $out .= "<text x='120' y='67' font-family='sans-serif' font-size='18' font-weight='bold' fill='#475569' text-anchor='middle'>:</text>";
        $out .= "<text x='246' y='67' font-family='sans-serif' font-size='18' font-weight='bold' fill='#1D4ED8' text-anchor='middle'>=</text>";
        $out .= "<text x='372' y='67' font-family='sans-serif' font-size='18' font-weight='bold' fill='#475569' text-anchor='middle'>:</text>";

        $out .= "<g transform='translate(382, 12)'>";
        $out .= "<rect x='0' y='0' width='96' height='100' rx='8' fill='#EFF6FF' stroke='#1D4ED8' stroke-width='2' stroke-dasharray='5,4'/>";
        $out .= "<text x='48' y='62' font-family='sans-serif' font-size='34' font-weight='bold' fill='#1D4ED8' text-anchor='middle'>?</text>";
        $out .= "</g></svg>";

        return $out;
    }

    protected function wrapMirrorSvg(string $origInner): string
    {
        $width = 270;
        $height = 124;
        $out = "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 {$width} {$height}' width='100%'>";
        $out .= "<rect x='0' y='0' width='{$width}' height='{$height}' rx='10' fill='#F8FAFC' stroke='#CBD5E1' stroke-width='1.5'/>";

        $out .= "<g transform='translate(14, 12)'>";
        $out .= "<rect x='0' y='0' width='96' height='100' rx='8' fill='#FFFFFF' stroke='#94A3B8' stroke-width='1.5'/>";
        $out .= $origInner;
        $out .= "</g>";

        // Mirror Axis
        $out .= "<line x1='135' y1='10' x2='135' y2='114' stroke='#DC2626' stroke-width='2.5' stroke-dasharray='6,4'/>";
        $out .= "<text x='135' y='120' font-family='sans-serif' font-size='9' font-weight='bold' fill='#DC2626' text-anchor='middle'>CERMIN</text>";

        $out .= "<g transform='translate(158, 12)'>";
        $out .= "<rect x='0' y='0' width='96' height='100' rx='8' fill='#EFF6FF' stroke='#1D4ED8' stroke-width='2' stroke-dasharray='5,4'/>";
        $out .= "<text x='48' y='62' font-family='sans-serif' font-size='34' font-weight='bold' fill='#1D4ED8' text-anchor='middle'>?</text>";
        $out .= "</g></svg>";

        return $out;
    }

    protected function shuffleOptions(string $correctInner, array $distractorInners): array
    {
        $items = [['inner' => $correctInner, 'is_correct' => true]];
        foreach (array_slice($distractorInners, 0, 4) as $d) {
            $items[] = ['inner' => $d, 'is_correct' => false];
        }
        shuffle($items);

        $letters = ['A', 'B', 'C', 'D', 'E'];
        $paths = [];
        $correctLetter = 'A';

        foreach ($items as $idx => $item) {
            $letter = $letters[$idx];
            $svg = $this->wrapOptionSvg($item['inner']);
            $paths['gambar_' . strtolower($letter)] = $this->storeSvg($svg, 'fig_opt_' . strtolower($letter));
            if ($item['is_correct']) {
                $correctLetter = $letter;
            }
        }

        return [
            'paths' => $paths,
            'correct_letter' => $correctLetter,
        ];
    }

    protected function storeSvg(string $svgContent, string $prefix): string
    {
        $filename = 'soal_gambar/' . $prefix . '_' . Str::random(12) . '.svg';
        Storage::disk('public')->put($filename, $svgContent);
        return $filename;
    }

    protected function persistSoal(array $data, array $options): Soal
    {
        $payload = [
            'kategori' => $data['kategori'],
            'standar_tahun' => $data['standar_tahun'],
            'sub_topik' => $data['sub_topik'],
            'teks_soal' => $data['teks_soal'],
            'opsi_a' => '-',
            'opsi_b' => '-',
            'opsi_c' => '-',
            'opsi_d' => '-',
            'opsi_e' => '-',
            'jawaban_benar' => $options['correct_letter'],
            'pembahasan' => $data['pembahasan'],
            'gambar_path' => $data['gambar_path'],
            'gambar_a' => $options['paths']['gambar_a'] ?? null,
            'gambar_b' => $options['paths']['gambar_b'] ?? null,
            'gambar_c' => $options['paths']['gambar_c'] ?? null,
            'gambar_d' => $options['paths']['gambar_d'] ?? null,
            'gambar_e' => $options['paths']['gambar_e'] ?? null,
        ];

        if (Schema::hasColumn('soals', 'exam_mode_id') && !empty($data['exam_mode_id'])) {
            $payload['exam_mode_id'] = $data['exam_mode_id'];
        }
        if (Schema::hasColumn('soals', 'created_by') && Auth::check()) {
            $payload['created_by'] = Auth::id();
        }
        if (Schema::hasColumn('soals', 'hash_soal')) {
            $payload['hash_soal'] = sha1($data['sub_topik'] . '|' . ($data['gambar_path'] ?? Str::random(16)));
        }

        return Soal::create($payload);
    }
}
