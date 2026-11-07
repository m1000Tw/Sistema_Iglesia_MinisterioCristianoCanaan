<?php
declare(strict_types=1);

/** Exportación PDF/XLSX sin dependencias externas ni paquetes Composer. */
final class ReporteExportador
{
    /** $secciones: [['titulo'=>..., 'columnas'=>[...], 'filas'=>[[...], ...]], ...] */
    public static function xlsx(string $titulo, string $periodo, array $secciones): string
    {
        $filas=[];
        $filas[]=['Sistema Iglesia - '.$titulo];
        $filas[]=['Período: '.$periodo.' | Generado: '.date('Y-m-d H:i')];
        $filas[]=[];
        $estilos=[1,0,0];
        foreach ($secciones as $seccion) {
            $filas[]=[$seccion['titulo']]; $estilos[]=1;
            $filas[]=$seccion['columnas']; $estilos[]=2;
            foreach ($seccion['filas'] as $r) { $filas[]=array_values($r); $estilos[]=0; }
            if (!$seccion['filas']) { $filas[]=['Sin registros en esta sección']; $estilos[]=0; }
            $filas[]=[]; $estilos[]=0;
        }
        $hoja='<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<sheetViews><sheetView workbookViewId="0"/></sheetViews>'
            .'<sheetFormatPr defaultRowHeight="17"/><cols>';
        for ($i=1;$i<=9;$i++) $hoja.='<col min="'.$i.'" max="'.$i.'" width="'.($i===1?26:21).'" customWidth="1"/>';
        $hoja.='</cols><sheetData>';
        foreach ($filas as $indice=>$fila) {
            $numero=$indice+1;
            $hoja.='<row r="'.$numero.'">';
            foreach ($fila as $col=>$valor) {
                if ($valor===null || $valor==='') continue;
                $celda=self::columna($col+1).$numero;
                $style=$estilos[$indice]??0;
                if (is_int($valor)||is_float($valor)) {
                    $hoja.='<c r="'.$celda.'" s="'.$style.'"><v>'.(string)$valor.'</v></c>';
                } else {
                    // inlineStr bloquea inyección de fórmulas desde nombres/campos editables.
                    $contenido=self::xml((string)$valor);
                    $hoja.='<c r="'.$celda.'" s="'.$style.'" t="inlineStr"><is><t xml:space="preserve">'.$contenido.'</t></is></c>';
                }
            }
            $hoja.='</row>';
        }
        $hoja.='</sheetData><pageMargins left="0.3" right="0.3" top="0.4" bottom="0.4" header="0.2" footer="0.2"/></worksheet>';
        $archivos=[
            '[Content_Types].xml'=>'<?xml version="1.0" encoding="UTF-8"?>'
                .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
                .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
                .'<Default Extension="xml" ContentType="application/xml"/>'
                .'<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
                .'<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
                .'<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
                .'</Types>',
            '_rels/.rels'=>'<?xml version="1.0" encoding="UTF-8"?>'
                .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
                .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
                .'</Relationships>',
            'xl/workbook.xml'=>'<?xml version="1.0" encoding="UTF-8"?>'
                .'<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
                .'<sheets><sheet name="Reporte" sheetId="1" r:id="rId1"/></sheets></workbook>',
            'xl/_rels/workbook.xml.rels'=>'<?xml version="1.0" encoding="UTF-8"?>'
                .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
                .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
                .'<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
                .'</Relationships>',
            'xl/styles.xml'=>'<?xml version="1.0" encoding="UTF-8"?>'
                .'<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
                .'<fonts count="2"><font><sz val="11"/><name val="Calibri"/></font><font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font></fonts>'
                .'<fills count="3"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill><fill><patternFill patternType="solid"><fgColor rgb="FF176B84"/><bgColor indexed="64"/></patternFill></fill></fills>'
                .'<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
                .'<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
                .'<cellXfs count="3"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/><xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/><xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/></cellXfs>'
                .'</styleSheet>',
            'xl/worksheets/sheet1.xml'=>$hoja,
        ];
        return self::zip($archivos);
    }

    /** PDF institucional con tablas y saltos automáticos de página. */
    public static function pdf(string $titulo, string $periodo, array $secciones): string
    {
        require_once __DIR__.'/ReportePdfDisenado.php';
        return ReportePdfDisenado::generar($titulo, $periodo, $secciones);
    }

    private static function columna(int $numero): string
    {
        $s='';
        while ($numero>0) {$numero--; $s=chr(65+$numero%26).$s; $numero=intdiv($numero,26);}
        return $s;
    }

    private static function xml(string $s): string
    {
        $s=preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u','',$s)??'';
        return htmlspecialchars($s,ENT_XML1|ENT_QUOTES,'UTF-8');
    }

    private static function zip(array $archivos): string
    {
        $local=''; $central=''; $n=0;
        foreach ($archivos as $nombre=>$contenido) {
            $tam=strlen($contenido); $crc=(int)sprintf('%u',crc32($contenido));
            $inicio=strlen($local); $n++;
            $local.=pack('VvvvvvVVVvv',0x04034b50,20,0,0,0,0,$crc,$tam,$tam,strlen($nombre),0).$nombre.$contenido;
            $central.=pack('VvvvvvvVVVvvvvvVV',0x02014b50,20,20,0,0,0,0,$crc,$tam,$tam,strlen($nombre),0,0,0,0,0,$inicio).$nombre;
        }
        return $local.$central.pack('VvvvvVVv',0x06054b50,0,0,$n,$n,strlen($central),strlen($local),0);
    }
}

