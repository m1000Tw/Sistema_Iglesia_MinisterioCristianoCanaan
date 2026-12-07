<?php
declare(strict_types=1);

final class EventoListaExportador
{
    public static function generar(array $evento, array $participantes, array $resumen, string $formato): string
    {
        return $formato === 'xlsx'
            ? self::xlsx($evento, $participantes, $resumen)
            : self::pdf($evento, $participantes, $resumen);
    }

    private static function pdf(array $evento, array $participantes, array $resumen): string
    {
        $image = self::loadImageBinary((string) ($evento['imagen_evento'] ?? ''));
        $rows = [];
        foreach ($participantes as $index => $p) {
            $rows[] = [
                (string) ($index + 1),
                trim((string) ($p['nombres'] ?? '') . ' ' . (string) ($p['apellidos'] ?? '')),
                (string) ($p['tipo'] ?? 'Miembro'),
                isset($p['edad']) ? (string)$p['edad'] : '—',
                (string) ($p['nombre_familia'] ?? '—'),
                $p['asistio'] === null ? 'Pendiente' : ((int) $p['asistio'] === 1 ? 'Sí' : 'No'),
                (string) ($p['observacion'] ?? ''),
            ];
        }

        $pages = [];
        $chunkSize = $image ? 17 : 22;
        $chunks = $rows ? array_chunk($rows, $chunkSize) : [[]];
        foreach ($chunks as $pageIndex => $chunk) {
            $pages[] = self::buildPdfPage($evento, $resumen, $chunk, $pageIndex, $image !== null);
        }

        $objects = [];
        $objectIndex = 1;
        $catalogId = $objectIndex++;
        $pagesId = $objectIndex++;
        $fontRegularId = $objectIndex++;
        $fontBoldId = $objectIndex++;
        $imageId = null;
        if ($image) {
            $imageId = $objectIndex++;
        }

        $pageObjectIds = [];
        $contentObjectIds = [];
        foreach ($pages as $_) {
            $pageObjectIds[] = $objectIndex++;
            $contentObjectIds[] = $objectIndex++;
        }

        $objects[$fontRegularId] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>";
        $objects[$fontBoldId] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>";
        if ($image && $imageId !== null) {
            $colorSpace = $image['colorSpace'] ?? '/DeviceRGB';
            $filter = $image['filter'];
            $binary = $image['data'];
            $objects[$imageId] = "<< /Type /XObject /Subtype /Image /Width {$image['width']} /Height {$image['height']} /ColorSpace {$colorSpace} /BitsPerComponent 8 /Filter {$filter} /Length ".strlen($binary)." >>\nstream\n{$binary}\nendstream";
        }

        $kids = [];
        foreach ($pages as $i => $content) {
            $pageId = $pageObjectIds[$i];
            $contentId = $contentObjectIds[$i];
            $kids[] = $pageId . ' 0 R';
            $objects[$contentId] = "<< /Length ".strlen($content)." >>\nstream\n{$content}\nendstream";
            $xObject = $imageId !== null ? "/XObject << /Im1 {$imageId} 0 R >>" : '';
            $objects[$pageId] = "<< /Type /Page /Parent {$pagesId} 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 {$fontRegularId} 0 R /F2 {$fontBoldId} 0 R >> {$xObject} >> /Contents {$contentId} 0 R >>";
        }

        $objects[$pagesId] = "<< /Type /Pages /Kids [".implode(' ', $kids)."] /Count ".count($kids)." >>";
        $objects[$catalogId] = "<< /Type /Catalog /Pages {$pagesId} 0 R >>";

        return self::buildPdfDocument($objects, $catalogId);
    }

    private static function buildPdfPage(array $evento, array $resumen, array $rows, int $pageIndex, bool $withImage): string
    {
        $c = [];
        $metaHora = !empty($evento['hora_inicio']) ? ' · ' . substr((string) $evento['hora_inicio'], 0, 5) : '';
        self::pdfFillRect($c, 36, 790, 523, 34, [0.93, 0.97, 0.99]);
        self::pdfText($c, 48, 810, 11, 'Ministerio Cristiano Canaán', true);
        self::pdfText($c, 48, 795, 9, 'Sistema Iglesia · Lista de asistencia');
        self::pdfText($c, 370, 810, 10, (string) ($evento['nombre'] ?? ''), true);
        self::pdfText($c, 370, 796, 8.5, trim((string) ($evento['fecha'] ?? '') . $metaHora));
        self::pdfText($c, 370, 784, 8.5, 'Coordinador: ' . ((string) ($evento['coordinador_visible'] ?? 'Por asignar')));

        $y = 748;
        if ($withImage && $pageIndex === 0) {
            self::pdfFillRect($c, 36, 642, 523, 92, [0.98, 0.99, 1]);
            self::pdfText($c, 50, 724, 10, 'Detalle del evento', true);
            self::pdfText($c, 50, 707, 9, 'Lugar: ' . ((string) ($evento['lugar'] ?? 'Lugar por definir')));
            self::pdfText($c, 50, 693, 9, 'Tipo: ' . ((string) ($evento['tipo_evento'] ?? 'General')));
            self::pdfText($c, 50, 679, 9, 'Registros: ' . (string) ($resumen['registrados'] ?? 0) . ' · Presentes: ' . (string) ($resumen['presentes'] ?? 0) . ' · Ausentes: ' . (string) ($resumen['ausentes'] ?? 0));
            self::pdfText($c, 50, 666, 8.2, 'Visitantes: ' . (string) ($resumen['visitantes'] ?? 0) . ' · Visitantes presentes: ' . (string) ($resumen['visitantes_presentes'] ?? 0));
            self::pdfImage($c, 425, 650, 110, 74);
            self::pdfText($c, 424, 643, 7.5, 'Foto del evento');
            $y = 620;
        }

        self::pdfFillRect($c, 36, $y, 523, 20, [0.13, 0.48, 0.62]);
        $headers = [
            ['No.', 25],
            ['Participante', 145],
            ['Tipo', 55],
            ['Edad', 38],
            ['Familia', 93],
            ['Asistió', 51],
            ['Observación', 116],
        ];
        $x = 40;
        foreach ($headers as [$label, $width]) {
            self::pdfText($c, $x, $y + 13, 8.5, $label, true, [1, 1, 1]);
            $x += $width;
        }

        $rowY = $y - 4;
        foreach ($rows as $row) {
            $rowY -= 24;
            self::pdfStrokeRect($c, 36, $rowY, 523, 24, [0.90, 0.93, 0.96]);
            $values = [
                [40, self::pdfLimit($row[0], 4)],
                [65, self::pdfLimit($row[1], 24)],
                [210, self::pdfLimit($row[2], 9)],
                [265, self::pdfLimit($row[3], 4)],
                [303, self::pdfLimit($row[4], 15)],
                [396, self::pdfLimit($row[5], 8)],
                [447, self::pdfLimit($row[6], 18)],
            ];
            foreach ($values as [$vx, $txt]) {
                self::pdfText($c, $vx, $rowY + 15, 8.2, $txt);
            }
        }

        if (!$rows) {
            self::pdfStrokeRect($c, 36, $rowY - 24, 523, 24, [0.90, 0.93, 0.96]);
            self::pdfText($c, 42, $rowY - 9, 8.5, 'No hay participantes cargados para este evento.');
            $rowY -= 24;
        }

        self::pdfText($c, 36, 28, 8, 'Generado: ' . date('Y-m-d H:i') . ' · Página ' . ($pageIndex + 1));
        return implode("\n", $c);
    }

    private static function xlsx(array $evento, array $participantes, array $resumen): string
    {
        $image = self::loadImageBinary((string) ($evento['imagen_evento'] ?? ''));
        $rows = [
            ['Lista de asistencia del evento'],
            ['Generado: ' . date('Y-m-d H:i')],
            [],
            ['Evento', (string) ($evento['nombre'] ?? '')],
            ['Fecha', trim((string) ($evento['fecha'] ?? '') . (!empty($evento['hora_inicio']) ? ' · ' . substr((string) $evento['hora_inicio'], 0, 5) : ''))],
            ['Lugar', (string) ($evento['lugar'] ?? 'Lugar por definir')],
            ['Coordinador', (string) ($evento['coordinador_visible'] ?? 'Por asignar')],
            ['Tipo', (string) ($evento['tipo_evento'] ?? 'General')],
            ['Registros', (string) ($resumen['registrados'] ?? 0)],
            ['Presentes', (string) ($resumen['presentes'] ?? 0)],
            ['Ausentes', (string) ($resumen['ausentes'] ?? 0)],
            ['Visitantes', (string) ($resumen['visitantes'] ?? 0)],
            [],
            ['No.', 'Participante', 'Tipo', 'Edad', 'Familia', 'Asistió', 'Observación'],
        ];
        $styles = [1,0,0,2,2,2,2,2,2,2,2,2,0,3];
        foreach ($participantes as $index => $p) {
            $rows[] = [
                (string) ($index + 1),
                trim((string) ($p['nombres'] ?? '') . ' ' . (string) ($p['apellidos'] ?? '')),
                (string) ($p['tipo'] ?? 'Miembro'),
                isset($p['edad']) ? (string)$p['edad'] : '—',
                (string) ($p['nombre_familia'] ?? '—'),
                $p['asistio'] === null ? 'Pendiente' : ((int) $p['asistio'] === 1 ? 'Sí' : 'No'),
                (string) ($p['observacion'] ?? ''),
            ];
            $styles[] = 0;
        }
        if (!$participantes) {
            $rows[] = ['Sin participantes registrados'];
            $styles[] = 0;
        }

        $worksheet = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            .'<sheetViews><sheetView workbookViewId="0"/></sheetViews>'
            .'<sheetFormatPr defaultRowHeight="20"/><cols>'
            .'<col min="1" max="1" width="10" customWidth="1"/>'
            .'<col min="2" max="2" width="28" customWidth="1"/>'
            .'<col min="3" max="3" width="25" customWidth="1"/>'
            .'<col min="4" max="4" width="11" customWidth="1"/>'
            .'<col min="5" max="5" width="27" customWidth="1"/>'
            .'<col min="6" max="6" width="14" customWidth="1"/>'
            .'<col min="7" max="7" width="28" customWidth="1"/>'
            .'</cols><sheetData>';
        foreach ($rows as $rIndex => $row) {
            $num = $rIndex + 1;
            $worksheet .= '<row r="'.$num.'">';
            foreach ($row as $cIndex => $value) {
                if ($value === null || $value === '') continue;
                $cell = self::xlsxCol($cIndex + 1) . $num;
                $style = (int) ($styles[$rIndex] ?? 0);
                $worksheet .= '<c r="'.$cell.'" s="'.$style.'" t="inlineStr"><is><t xml:space="preserve">'.self::xml((string) $value).'</t></is></c>';
            }
            $worksheet .= '</row>';
        }
        $worksheet .= '</sheetData>';
        if ($image) {
            $worksheet .= '<drawing r:id="rId1"/>';
        }
        $worksheet .= '<pageMargins left="0.3" right="0.3" top="0.4" bottom="0.4" header="0.2" footer="0.2"/></worksheet>';

        $stylesXml = '<?xml version="1.0" encoding="UTF-8"?>'
            .'<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<fonts count="3"><font><sz val="11"/><name val="Calibri"/></font><font><b/><sz val="14"/><color rgb="FF17304C"/><name val="Calibri"/></font><font><b/><sz val="11"/><color rgb="FF17304C"/><name val="Calibri"/></font></fonts>'
            .'<fills count="5"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill><fill><patternFill patternType="solid"><fgColor rgb="FFF2F8FC"/><bgColor indexed="64"/></patternFill></fill><fill><patternFill patternType="solid"><fgColor rgb="FF176B84"/><bgColor indexed="64"/></patternFill></fill><fill><patternFill patternType="solid"><fgColor rgb="FFEAF5F8"/><bgColor indexed="64"/></patternFill></fill></fills>'
            .'<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
            .'<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            .'<cellXfs count="4">'
            .'<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            .'<xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/>'
            .'<xf numFmtId="0" fontId="2" fillId="4" borderId="0" xfId="0" applyFont="1" applyFill="1"/>'
            .'<xf numFmtId="0" fontId="2" fillId="3" borderId="0" xfId="0" applyFont="1" applyFill="1"/>'
            .'</cellXfs></styleSheet>';

        $files = [
            '[Content_Types].xml' => '<?xml version="1.0" encoding="UTF-8"?>'
                .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
                .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
                .'<Default Extension="xml" ContentType="application/xml"/>'
                .($image ? '<Default Extension="'.$image['extension'].'" ContentType="'.$image['mime'].'"/>' : '')
                .'<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
                .'<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
                .'<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
                .($image ? '<Override PartName="/xl/drawings/drawing1.xml" ContentType="application/vnd.openxmlformats-officedocument.drawing+xml"/>' : '')
                .'</Types>',
            '_rels/.rels' => '<?xml version="1.0" encoding="UTF-8"?>'
                .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
                .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
                .'</Relationships>',
            'xl/workbook.xml' => '<?xml version="1.0" encoding="UTF-8"?>'
                .'<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
                .'<sheets><sheet name="Asistencia" sheetId="1" r:id="rId1"/></sheets></workbook>',
            'xl/_rels/workbook.xml.rels' => '<?xml version="1.0" encoding="UTF-8"?>'
                .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
                .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
                .'<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
                .'</Relationships>',
            'xl/styles.xml' => $stylesXml,
            'xl/worksheets/sheet1.xml' => $worksheet,
        ];

        if ($image) {
            $files['xl/worksheets/_rels/sheet1.xml.rels'] = '<?xml version="1.0" encoding="UTF-8"?>'
                .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
                .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/drawing" Target="../drawings/drawing1.xml"/>'
                .'</Relationships>';
            $files['xl/drawings/drawing1.xml'] = '<?xml version="1.0" encoding="UTF-8"?>'
                .'<xdr:wsDr xmlns:xdr="http://schemas.openxmlformats.org/drawingml/2006/spreadsheetDrawing" xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
                .'<xdr:twoCellAnchor editAs="oneCell">'
                .'<xdr:from><xdr:col>7</xdr:col><xdr:colOff>0</xdr:colOff><xdr:row>0</xdr:row><xdr:rowOff>0</xdr:rowOff></xdr:from>'
                .'<xdr:to><xdr:col>10</xdr:col><xdr:colOff>0</xdr:colOff><xdr:row>7</xdr:row><xdr:rowOff>0</xdr:rowOff></xdr:to>'
                .'<xdr:pic><xdr:nvPicPr><xdr:cNvPr id="1" name="Evento" descr="Foto del evento"/><xdr:cNvPicPr/></xdr:nvPicPr>'
                .'<xdr:blipFill><a:blip r:embed="rId1"/><a:stretch><a:fillRect/></a:stretch></xdr:blipFill>'
                .'<xdr:spPr><a:prstGeom prst="rect"><a:avLst/></a:prstGeom></xdr:spPr></xdr:pic>'
                .'<xdr:clientData/></xdr:twoCellAnchor></xdr:wsDr>';
            $files['xl/drawings/_rels/drawing1.xml.rels'] = '<?xml version="1.0" encoding="UTF-8"?>'
                .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
                .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/image" Target="../media/image1.'.$image['extension'].'"/>'
                .'</Relationships>';
            $files['xl/media/image1.'.$image['extension']] = $image['data'];
        }

        return self::zip($files);
    }

    private static function loadImageBinary(string $path): ?array
    {
        $full = self::resolveImagePath($path);
        if (!$full || !is_file($full)) {
            return null;
        }
        $info = @getimagesize($full);
        if (!$info) {
            return null;
        }
        $type = $info[2] ?? IMAGETYPE_JPEG;
        if ($type === IMAGETYPE_JPEG) {
            return [
                'data' => (string) file_get_contents($full),
                'width' => (int) $info[0],
                'height' => (int) $info[1],
                'filter' => '/DCTDecode',
                'colorSpace' => '/DeviceRGB',
                'extension' => 'jpg',
                'mime' => 'image/jpeg',
            ];
        }
        if ($type === IMAGETYPE_PNG && function_exists('imagecreatefrompng') && function_exists('imagejpeg')) {
            $resource = @imagecreatefrompng($full);
            if (!$resource) return null;
            if (!imageistruecolor($resource)) {
                imagepalettetotruecolor($resource);
            }
            $background = imagecreatetruecolor(imagesx($resource), imagesy($resource));
            $white = imagecolorallocate($background, 255, 255, 255);
            imagefill($background, 0, 0, $white);
            imagecopy($background, $resource, 0, 0, 0, 0, imagesx($resource), imagesy($resource));
            ob_start();
            imagejpeg($background, null, 88);
            $data = (string) ob_get_clean();
            imagedestroy($background);
            imagedestroy($resource);
            return [
                'data' => $data,
                'width' => (int) $info[0],
                'height' => (int) $info[1],
                'filter' => '/DCTDecode',
                'colorSpace' => '/DeviceRGB',
                'extension' => 'jpg',
                'mime' => 'image/jpeg',
            ];
        }
        return null;
    }

    private static function resolveImagePath(string $path): ?string
    {
        $path = trim($path);
        if ($path === '' || preg_match('#^https?://#i', $path)) {
            return null;
        }
        $public = dirname(__DIR__, 2) . '/public/';
        $candidate = realpath($public . ltrim(str_replace('\\', '/', $path), '/'));
        if ($candidate && str_starts_with($candidate, realpath($public) ?: $public)) {
            return $candidate;
        }
        return null;
    }

    private static function buildPdfDocument(array $objects, int $rootId): string
    {
        ksort($objects);
        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $id => $content) {
            $offsets[$id] = strlen($pdf);
            $pdf .= $id . " 0 obj\n" . $content . "\nendobj\n";
        }
        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 " . (count($objects) + 1) . "\n";
        $pdf .= sprintf("%010d 65535 f \n", 0);
        for ($i = 1; $i <= count($objects); $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i] ?? 0);
        }
        $pdf .= "trailer << /Size " . (count($objects) + 1) . " /Root {$rootId} 0 R >>\nstartxref\n{$xrefOffset}\n%%EOF";
        return $pdf;
    }

    private static function pdfText(array &$c, float $x, float $y, float $size, string $text, bool $bold = false, array $rgb = [0.12, 0.22, 0.33]): void
    {
        $font = $bold ? '/F2' : '/F1';
        $c[] = sprintf('BT %.3F %.3F %.3F rg %s %.2F Tf 1 0 0 1 %.2F %.2F Tm (%s) Tj ET',
            $rgb[0], $rgb[1], $rgb[2], $font, $size, $x, $y, self::pdfEscape($text));
    }

    private static function pdfFillRect(array &$c, float $x, float $y, float $w, float $h, array $rgb): void
    {
        $c[] = sprintf('%.3F %.3F %.3F rg %.2F %.2F %.2F %.2F re f', $rgb[0], $rgb[1], $rgb[2], $x, $y, $w, $h);
    }

    private static function pdfStrokeRect(array &$c, float $x, float $y, float $w, float $h, array $rgb): void
    {
        $c[] = sprintf('%.3F %.3F %.3F RG %.2F %.2F %.2F %.2F re S', $rgb[0], $rgb[1], $rgb[2], $x, $y, $w, $h);
    }

    private static function pdfImage(array &$c, float $x, float $y, float $w, float $h): void
    {
        $c[] = sprintf('q %.2F 0 0 %.2F %.2F %.2F cm /Im1 Do Q', $w, $h, $x, $y);
    }

    private static function pdfEscape(string $text): string
    {
        $converted = iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $text);
        $converted = $converted === false ? $text : $converted;
        return str_replace(["\\", "(", ")"], ["\\\\", "\\(", "\\)"], $converted);
    }

    private static function pdfLimit(string $text, int $max): string
    {
        $text = trim($text);
        if (function_exists('mb_strlen') && function_exists('mb_substr')) {
            if (mb_strlen($text, 'UTF-8') <= $max) {
                return $text;
            }
            return rtrim(mb_substr($text, 0, max(1, $max - 1), 'UTF-8')) . '…';
        }
        if (strlen($text) <= $max) {
            return $text;
        }
        return rtrim(substr($text, 0, max(1, $max - 1))) . '...';
    }

    private static function xlsxCol(int $number): string
    {
        $s = '';
        while ($number > 0) {
            $number--;
            $s = chr(65 + $number % 26) . $s;
            $number = intdiv($number, 26);
        }
        return $s;
    }

    private static function xml(string $text): string
    {
        $text = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', $text) ?? '';
        return htmlspecialchars($text, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    private static function zip(array $files): string
    {
        $local = '';
        $central = '';
        $n = 0;
        foreach ($files as $name => $content) {
            $content = (string) $content;
            $size = strlen($content);
            $crc = (int) sprintf('%u', crc32($content));
            $offset = strlen($local);
            $n++;
            $local .= pack('VvvvvvVVVvv', 0x04034b50, 20, 0, 0, 0, 0, $crc, $size, $size, strlen($name), 0) . $name . $content;
            $central .= pack('VvvvvvvVVVvvvvvVV', 0x02014b50, 20, 20, 0, 0, 0, 0, $crc, $size, $size, strlen($name), 0, 0, 0, 0, 0, $offset) . $name;
        }
        return $local . $central . pack('VvvvvVVv', 0x06054b50, 0, 0, $n, $n, strlen($central), strlen($local), 0);
    }
}
