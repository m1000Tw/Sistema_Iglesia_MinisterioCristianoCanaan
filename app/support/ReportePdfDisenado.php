<?php
declare(strict_types=1);

/**
 * PDF institucional con tablas, ajuste de columnas, logo y paginación automática.
 * No necesita Composer, GD, TCPDF ni un servidor externo.
 * Recibe exactamente las mismas secciones que utiliza la exportación XLSX.
 */
final class ReportePdfDisenado
{
    private const NAVY = [0.170, 0.220, 0.270];
    private const TEAL = [0.380, 0.470, 0.540];
    private const LIGHT = [0.965, 0.972, 0.978];
    private const LIGHTER = [0.985, 0.988, 0.992];
    private const MUTED = [0.430, 0.490, 0.550];
    private const BORDER = [0.860, 0.890, 0.920];
    private const WHITE = [1.0, 1.0, 1.0];
    private const INK = [0.170, 0.210, 0.250];

    private float $w;
    private float $h;
    private float $left = 39.0;
    private float $right = 39.0;
    private float $y = 0.0;
    private float $lowerLimit = 51.0;
    private string $drawing = '';
    /** @var list<string> */
    private array $pages = [];
    private string $title;
    private string $period;
    private int $sectionsCount = 0;
    private int $totalRows = 0;
    private string $generatedAt;
    private ?string $logoData = null;
    private int $logoWidth = 0;
    private int $logoHeight = 0;

    /** @param array<int,array{titulo:string,columnas:array,filas:array}> $secciones */
    public static function generar(string $titulo, string $periodo, array $secciones): string
    {
        $pdf = new self($titulo, $periodo, $secciones);
        $pdf->newPage();
        foreach ($secciones as $index => $section) {
            $pdf->renderSection($section, $index + 1);
        }
        return $pdf->build();
    }

    private function __construct(string $titulo, string $periodo, array $sections)
    {
        $maxCols = 0;
        foreach ($sections as $section) {
            $maxCols = max($maxCols, count($section['columnas'] ?? []));
            $this->totalRows += count($section['filas'] ?? []);
        }
        $landscape = $maxCols >= 7;
        $this->w = $landscape ? 842 : 595;
        $this->h = $landscape ? 595 : 842;
        $this->sectionsCount = count($sections);
        $this->title = $titulo;
        $this->period = $periodo;
        $this->generatedAt = date('d/m/Y H:i');
        $this->cargarLogo();
    }

    private function cargarLogo(): void
    {
        $candidatos = [
            __DIR__ . '/../../public/img/logo-iglesia-reportes.jpg',
            __DIR__ . '/../../public/img/logo-iglesia.jpg',
        ];
        foreach ($candidatos as $ruta) {
            if (!is_file($ruta) || !is_readable($ruta)) {
                continue;
            }
            $tam = @getimagesize($ruta);
            if (!$tam || ($tam[2] ?? null) !== IMAGETYPE_JPEG) {
                continue;
            }
            $datos = @file_get_contents($ruta);
            if ($datos === false || $datos === '') {
                continue;
            }
            $this->logoData = $datos;
            $this->logoWidth = (int)($tam[0] ?? 0);
            $this->logoHeight = (int)($tam[1] ?? 0);
            break;
        }
    }

    private function newPage(): void
    {
        if ($this->drawing !== '') {
            $this->pages[] = $this->drawing;
        }
        $this->drawing = '';

        // Encabezado sobrio.
        $this->rect(0, $this->h - 112, $this->w, 112, self::WHITE);
        $this->rect(0, $this->h - 113.5, $this->w, 1.5, self::BORDER);
        $this->rect(0, $this->h - 112, 5, 112, self::TEAL);

        if ($this->logoData !== null && $this->logoWidth > 0 && $this->logoHeight > 0) {
            $destW = 56.0;
            $destH = max(22.0, $destW * ($this->logoHeight / max(1, $this->logoWidth)));
            if ($destH > 44.0) {
                $destH = 44.0;
                $destW = $destH * ($this->logoWidth / max(1, $this->logoHeight));
            }
            $this->image('Im1', $this->left, $this->h - 57 - $destH / 2.0, $destW, $destH);
        } else {
            $this->roundedRect($this->left, $this->h - 54, 38, 36, 8, self::TEAL);
            $this->text('MC', $this->left + 9, $this->h - 41, 13, 'F2', self::WHITE);
        }

        $textStart = $this->logoData !== null ? $this->left + 68 : $this->left + 51;
        $this->text('MINISTERIO CRISTIANO CANAÁN', $textStart, $this->h - 30, 10, 'F2', self::NAVY);
        $this->text('Sistema Iglesia · Reporte institucional', $textStart, $this->h - 46, 7.8, 'F1', self::MUTED);
        $this->roundedRect($this->w - $this->right - 106, $this->h - 46, 106, 23, 9, self::LIGHT);
        $this->text('REPORTE GENERAL', $this->w - $this->right - 92, $this->h - 39, 7.9, 'F2', self::NAVY);
        $this->fittedText($this->title, $this->left, $this->h - 84, $this->w - $this->left - $this->right, 14.5, 10, 'F2', self::INK);
        $this->fittedText($this->period, $this->left, $this->h - 101, $this->w - $this->left - $this->right, 8.6, 7.2, 'F1', self::MUTED);

        $width = ($this->w - $this->left - $this->right - 20) / 3.0;
        $cards = [
            ['SECCIONES', (string)$this->sectionsCount],
            ['FILAS REPORTADAS', (string)$this->totalRows],
            ['GENERADO', $this->generatedAt],
        ];
        foreach ($cards as $i => $card) {
            $x = $this->left + $i * ($width + 10);
            $y = $this->h - 176;
            $this->roundedRect($x, $y, $width, 43, 7, self::LIGHTER);
            $this->line($x, $y, $x + $width, $y, self::BORDER, 0.6);
            $this->text($card[0], $x + 11, $y + 26, 7.4, 'F2', self::MUTED);
            $this->fittedText($card[1], $x + 11, $y + 10, $width - 22, 11.2, 8.5, 'F2', self::INK);
        }
        $this->y = $this->h - 195;
    }

    private function renderSection(array $section, int $sectionNo): void
    {
        $cols = array_values($section['columnas'] ?? []);
        $rows = array_values($section['filas'] ?? []);
        $title = (string)($section['titulo'] ?? 'Detalle');
        if (!$cols) return;
        $widths = $this->columnWidths($cols, $rows);
        $this->sectionHead($title, $sectionNo, count($rows), false, $cols, $widths);
        if (!$rows) {
            if ($this->y < $this->lowerLimit + 35) {
                $this->newPage();
                $this->sectionHead($title, $sectionNo, 0, true, $cols, $widths);
            }
            $height = 28.0;
            $this->rect($this->left, $this->y - $height, array_sum($widths), $height, self::LIGHT);
            $this->text('Sin registros para el período seleccionado', $this->left + 12, $this->y - 18, 9, 'F3', self::MUTED);
            $this->y -= $height;
        }
        foreach ($rows as $rowIndex => $row) {
            $normalized = array_values($row);
            $cellLines = [];
            foreach ($cols as $colIndex => $_label) {
                $cellLines[] = $this->wrap((string)($normalized[$colIndex] ?? ''), $widths[$colIndex] - 15, 8.1);
            }
            $wholeRowHeight = max(26.0, 12.5 + 11.4 * max(array_map('count', $cellLines)));
            $freshPageCapacity = $this->h - 321.0;
            if ($wholeRowHeight > ($this->y - $this->lowerLimit)
                && $wholeRowHeight <= $freshPageCapacity) {
                $this->newPage();
                $this->sectionHead($title, $sectionNo, count($rows), true, $cols, $widths);
            }
            while (max(array_map('count', $cellLines)) > 0) {
                $available = $this->y - $this->lowerLimit;
                $fits = (int)floor(($available - 13) / 11.4);
                if ($fits < 1 || $available < 26) {
                    $this->newPage();
                    $this->sectionHead($title, $sectionNo, count($rows), true, $cols, $widths);
                    continue;
                }
                $linesToUse = min($fits, max(array_map('count', $cellLines)));
                $rowH = max(26.0, 12.5 + 11.4 * $linesToUse);
                if ($rowH > $available) {
                    $this->newPage();
                    $this->sectionHead($title, $sectionNo, count($rows), true, $cols, $widths);
                    continue;
                }
                $shade = $rowIndex % 2 === 0 ? self::WHITE : self::LIGHTER;
                $this->rect($this->left, $this->y - $rowH, array_sum($widths), $rowH, $shade);
                $this->line($this->left, $this->y - $rowH, $this->left + array_sum($widths), $this->y - $rowH, self::BORDER, 0.4);
                $xx = $this->left;
                foreach ($cols as $colIndex => $label) {
                    $toDraw = array_splice($cellLines[$colIndex], 0, $linesToUse);
                    $numeric = $this->isNumberColumn($label, $normalized[$colIndex] ?? '');
                    foreach ($toDraw as $lineIndex => $str) {
                        $baseline = $this->y - 15.7 - 11.4 * $lineIndex;
                        if ($numeric) {
                            $tw = $this->widthOf($str, 8.1, 'F1');
                            $this->text($str, $xx + $widths[$colIndex] - 8 - $tw, $baseline, 8.1, 'F1', self::INK);
                        } else {
                            $this->text($str, $xx + 7.5, $baseline, 8.1, 'F1', self::INK);
                        }
                    }
                    $xx += $widths[$colIndex];
                    if ($colIndex < count($cols) - 1) {
                        $this->line($xx, $this->y, $xx, $this->y - $rowH, self::BORDER, 0.30);
                    }
                }
                $this->y -= $rowH;
                if (max(array_map('count', $cellLines)) > 0) {
                    $this->newPage();
                    $this->sectionHead($title, $sectionNo, count($rows), true, $cols, $widths);
                }
            }
        }
        $this->y -= 17;
    }

    private function sectionHead(string $title, int $number, int $count, bool $continued, array $cols, array $widths): void
    {
        if ($this->y < $this->lowerLimit + 80) {
            $this->newPage();
            $continued = true;
        }
        $this->roundedRect($this->left, $this->y - 17, 24, 20, 4, self::TEAL);
        $this->text(sprintf('%02d', $number), $this->left + 6.2, $this->y - 10.6, 8.2, 'F2', self::WHITE);
        $showTitle = $title . ($continued ? ' (continuación)' : '');
        $this->fittedText($showTitle, $this->left + 34, $this->y - 10.4, $this->w - $this->left - $this->right - 145, 12, 9, 'F2', self::NAVY);
        $countText = $count === 1 ? '1 registro' : $count . ' registros';
        $this->text($countText, $this->w - $this->right - $this->widthOf($countText, 8.1, 'F1'), $this->y - 10.3, 8.1, 'F1', self::MUTED);
        $this->y -= 30;
        $hh = 25.0;
        $this->rect($this->left, $this->y - $hh, array_sum($widths), $hh, self::TEAL);
        $xx = $this->left;
        foreach ($cols as $i => $header) {
            $this->fittedText((string)$header, $xx + 7, $this->y - 16, $widths[$i] - 12, 7.8, 6.4, 'F2', self::WHITE);
            $xx += $widths[$i];
        }
        $this->y -= $hh;
    }

    private function columnWidths(array $cols, array $rows): array
    {
        $weights = [];
        $minimums = [];
        foreach ($cols as $i => $label) {
            $max = min(28, mbPdfLen((string)$label));
            $len = [];
            foreach (array_slice($rows, 0, 60) as $row) {
                $len[] = min(32, mbPdfLen((string)($row[$i] ?? '')));
            }
            sort($len);
            if ($len) $max = max($max, $len[(int)floor(0.75 * (count($len) - 1))]);
            $label = (string)$label;
            $weight = 30.0 + $max * 4.6;
            if (preg_match('/nombre|artículo|evento|responsable|descripción|ubicación|equipo/i', $label)) $weight *= 1.27;
            if (preg_match('/^id$|^no\.?$|^mes$|^fecha$|^total$|^cantidad$|presentes|ausentes/i', $label)) $weight *= 0.82;
            $weights[] = max(47, $weight);
            $minimum = 40.0;
            if (preg_match('/^código$/iu', $label)) $minimum = 70.0;
            elseif (preg_match('/^artículo$|^responsable$/iu', $label)) $minimum = 125.0;
            elseif (preg_match('/^ubicación$/iu', $label)) $minimum = 72.0;
            elseif (preg_match('/^categoría$|^estado$/iu', $label)) $minimum = 65.0;
            elseif (preg_match('/^mantenimiento$|^disponibles$/iu', $label)) $minimum = 65.0;
            elseif (preg_match('/^prestados$|^cumplimiento %$/iu', $label)) $minimum = 60.0;
            elseif (preg_match('/^fecha$/iu', $label)) $minimum = 63.0;
            $minimums[] = $minimum;
        }
        $usable = $this->w - $this->left - $this->right;
        $sumMin = array_sum($minimums);
        if ($sumMin > $usable) {
            return array_map(static fn($m) => $usable * $m / $sumMin, $minimums);
        }
        $extra = $usable - $sumMin;
        $sumWeights = array_sum($weights);
        $widths = [];
        foreach ($weights as $i => $weight) {
            $widths[] = $minimums[$i] + $extra * $weight / $sumWeights;
        }
        return $widths;
    }

    private function isNumberColumn(string $label, mixed $value): bool
    {
        if (!preg_match('/^-?\d+(?:\.\d+)?$/', trim((string)$value))) return false;
        return !preg_match('/^código$|^id$|^no\.?$/iu', trim($label));
    }

    /** @return list<string> */
    private function wrap(string $text, float $maxWidth, float $font): array
    {
        $text = trim(preg_replace('/\s+/u', ' ', $text) ?? '');
        if ($text === '') return ['—'];
        $tokens = preg_split('/\s+/u', $text) ?: [$text];
        $lines=[];
        $line='';
        foreach ($tokens as $word) {
            $candidate = $line === '' ? $word : $line.' '.$word;
            if ($this->widthOf($candidate, $font, 'F1') <= $maxWidth) {
                $line=$candidate;
                continue;
            }
            if ($line !== '') { $lines[]=$line; $line=''; }
            if ($this->widthOf($word, $font, 'F1') <= $maxWidth) { $line=$word; continue; }
            $chars=preg_split('//u', $word, -1, PREG_SPLIT_NO_EMPTY) ?: [];
            foreach ($chars as $c) {
                if ($line !== '' && $this->widthOf($line.$c, $font, 'F1') > $maxWidth) {
                    $lines[]=$line;
                    $line='';
                }
                $line.=$c;
            }
        }
        if ($line !== '') $lines[]=$line;
        return $lines ?: ['—'];
    }

    private function fittedText(string $s, float $x, float $y, float $limit, float $size, float $minSize, string $font, array $color): void
    {
        while ($size > $minSize && $this->widthOf($s, $size, $font) > $limit) $size -= 0.3;
        if ($this->widthOf($s, $size, $font) > $limit) {
            $p = preg_split('//u', $s, -1, PREG_SPLIT_NO_EMPTY) ?: [];
            while ($p && $this->widthOf(implode('', $p).'…', $size, $font) > $limit) array_pop($p);
            $s=implode('', $p).'…';
        }
        $this->text($s, $x, $y, $size, $font, $color);
    }

    private function widthOf(string $s, float $size, string $font): float
    {
        $b = iconv('UTF-8', 'WINDOWS-1252//TRANSLIT//IGNORE', $s);
        if ($b === false) return strlen($s) * $size * 0.57;
        $w = 0.0;
        for ($i = 0, $n = strlen($b); $i < $n; $i++) {
            $c = $b[$i];
            if ($c === ' ') $v = 0.278;
            elseif (str_contains('il.,:;!|\'`', $c)) $v = 0.24;
            elseif (str_contains('tfrjI()', $c)) $v = 0.35;
            elseif (str_contains('MW@%&', $c)) $v = 0.84;
            elseif (str_contains('mw', $c)) $v = 0.75;
            elseif (ctype_upper($c)) $v = 0.67;
            elseif (ctype_digit($c)) $v = 0.56;
            else $v = 0.55;
            $w += $v;
        }
        return $w * $size * ($font === 'F2' ? 1.03 : 1.0);
    }

    private function text(string $s, float $x, float $y, float $size, string $font, array $color): void
    {
        $this->drawing .= $this->rgb($color).' rg BT /'.$font.' '.sprintf('%.2f', $size).' Tf '
            .sprintf('%.2f %.2f', $x, $y).' Td ('.$this->pdfText($s).") Tj ET\n";
    }

    private function rect(float $x, float $y, float $w, float $h, array $color): void
    {
        $this->drawing .= $this->rgb($color).' rg '.sprintf('%.2f %.2f %.2f %.2f re f', $x, $y, $w, $h)."\n";
    }

    private function roundedRect(float $x, float $y, float $w, float $h, float $r, array $color): void
    {
        $k=0.55228475;
        $this->drawing .= $this->rgb($color).' rg '.
            sprintf('%.2f %.2f m %.2f %.2f l ', $x+$r,$y,$x+$w-$r,$y).
            sprintf('%.2f %.2f %.2f %.2f %.2f %.2f c ', $x+$w-$r+$k*$r,$y,$x+$w,$y+$r-$k*$r,$x+$w,$y+$r).
            sprintf('%.2f %.2f l ', $x+$w,$y+$h-$r).
            sprintf('%.2f %.2f %.2f %.2f %.2f %.2f c ', $x+$w,$y+$h-$r+$k*$r,$x+$w-$r+$k*$r,$y+$h,$x+$w-$r,$y+$h).
            sprintf('%.2f %.2f l ', $x+$r,$y+$h).
            sprintf('%.2f %.2f %.2f %.2f %.2f %.2f c ', $x+$r-$k*$r,$y+$h,$x,$y+$h-$r+$k*$r,$x,$y+$h-$r).
            sprintf('%.2f %.2f l ', $x,$y+$r).
            sprintf('%.2f %.2f %.2f %.2f %.2f %.2f c f', $x,$y+$r-$k*$r,$x+$r-$k*$r,$y,$x+$r,$y)."\n";
    }

    private function line(float $x1, float $y1, float $x2, float $y2, array $color, float $width): void
    {
        $this->drawing .= $this->rgb($color).' RG '.sprintf('%.2f w %.2f %.2f m %.2f %.2f l S', $width,$x1,$y1,$x2,$y2)."\n";
    }

    private function image(string $name, float $x, float $y, float $w, float $h): void
    {
        $this->drawing .= sprintf("q %.2f 0 0 %.2f %.2f %.2f cm /%s Do Q\n", $w, $h, $x, $y, $name);
    }

    private function rgb(array $c): string
    {
        return sprintf('%.3f %.3f %.3f', $c[0], $c[1], $c[2]);
    }

    private function pdfText(string $text): string
    {
        $text = preg_replace('/[\x00-\x1F\x7F]/u', ' ', $text) ?? '';
        $latin = iconv('UTF-8', 'WINDOWS-1252//TRANSLIT//IGNORE', $text);
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $latin === false ? '' : $latin);
    }

    private function build(): string
    {
        $this->pages[] = $this->drawing;
        $total = count($this->pages);

        $catalogId = 1;
        $pagesId = 2;
        $fontRegularId = 3;
        $fontBoldId = 4;
        $fontItalicId = 5;
        $nextId = 6;
        $logoId = null;

        $obj = [
            $catalogId => '<< /Type /Catalog /Pages '.$pagesId.' 0 R >>',
            $fontRegularId => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>',
            $fontBoldId => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>',
            $fontItalicId => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Oblique /Encoding /WinAnsiEncoding >>',
        ];

        if ($this->logoData !== null && $this->logoWidth > 0 && $this->logoHeight > 0) {
            $logoId = $nextId++;
            $obj[$logoId] = '<< /Type /XObject /Subtype /Image /Width '.$this->logoWidth
                .' /Height '.$this->logoHeight.' /ColorSpace /DeviceRGB /BitsPerComponent 8 '
                .'/Filter /DCTDecode /Length '.strlen($this->logoData).' >>' . "\nstream\n"
                . $this->logoData . "\nendstream";
        }

        $refs=[];
        foreach ($this->pages as $i => $page) {
            $p = $nextId + $i * 2;
            $c = $p + 1;
            $refs[]=$p.' 0 R';
            $footer = $this->rgb(self::BORDER).' RG 0.65 w '.
                sprintf('%.2f 41 m %.2f 41 l S', $this->left, $this->w-$this->right)."\n";
            $footer .= $this->rgb(self::MUTED).' rg BT /F1 8 Tf '.
                sprintf('%.2f 27', $this->left).' Td (MINISTERIO CRISTIANO CANAAN  /  SISTEMA IGLESIA) Tj ET' ."\n";
            $label = 'Página '.($i+1).' de '.$total;
            $x = $this->w-$this->right-$this->widthOf($label, 8, 'F1');
            $footer .= $this->rgb(self::MUTED).' rg BT /F1 8 Tf '.
                sprintf('%.2f 27', $x).' Td ('.$this->pdfText($label).") Tj ET\n";
            $stream=$page.$footer;
            $resources = '/Resources << /Font << /F1 '.$fontRegularId.' 0 R /F2 '.$fontBoldId.' 0 R /F3 '.$fontItalicId.' 0 R >>';
            if ($logoId !== null) {
                $resources .= ' /XObject << /Im1 '.$logoId.' 0 R >>';
            }
            $resources .= ' >>';
            $obj[$p]='<< /Type /Page /Parent '.$pagesId.' 0 R /MediaBox [0 0 '.(int)$this->w.' '.(int)$this->h.'] '
                .$resources.' /Contents '.$c.' 0 R >>';
            $obj[$c]='<< /Length '.strlen($stream).' >>' ."\nstream\n".$stream."endstream";
        }
        $obj[$pagesId]='<< /Type /Pages /Kids ['.implode(' ', $refs).'] /Count '.$total.' >>';
        ksort($obj, SORT_NUMERIC);
        $bytes="%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
        $offsets=[];
        foreach ($obj as $id => $value) {
            $offsets[$id]=strlen($bytes);
            $bytes .= $id." 0 obj\n".$value."\nendobj\n";
        }
        $xref=strlen($bytes);
        $count=max(array_keys($obj))+1;
        $bytes.="xref\n0 $count\n0000000000 65535 f \n";
        for ($i=1; $i<$count; $i++) $bytes.=sprintf('%010d 00000 n ', $offsets[$i])."\n";
        $bytes.="trailer\n<< /Size $count /Root 1 0 R >>\nstartxref\n$xref\n%%EOF";
        return $bytes;
    }
}

/** Compatible con instalaciones de PHP sin extensión mbstring. */
function mbPdfLen(string $s): int { return preg_match_all('/./us', $s) ?: 0; }
