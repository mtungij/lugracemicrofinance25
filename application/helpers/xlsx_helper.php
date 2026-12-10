<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('xlsx_download')) {
    /**
     * Send a simple one-sheet .xlsx (header row bold) to the browser.
     * Falls back to CSV when the zip extension is missing.
     *
     * @param string $filename without extension
     * @param array  $headers  column titles
     * @param array  $rows     list of arrays (numbers stay numeric)
     * @param string $title    optional title row above the headers
     */
    function xlsx_download($filename, array $headers, array $rows, $title = '') {
        $filename = preg_replace('/[^A-Za-z0-9_\-]/', '_', $filename);
        if (!class_exists('ZipArchive')) {
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="'.$filename.'.csv"');
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            if ($title !== '') { fputcsv($out, array($title)); }
            fputcsv($out, $headers);
            foreach ($rows as $r) { fputcsv($out, array_values($r)); }
            fclose($out);
            exit;
        }

        $esc = function ($v) {
            $v = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', (string) $v);
            return htmlspecialchars($v, ENT_QUOTES | ENT_XML1, 'UTF-8');
        };
        $col = function ($i) {
            $s = '';
            for ($i++; $i > 0; $i = intdiv($i - 1, 26)) { $s = chr(65 + ($i - 1) % 26) . $s; }
            return $s;
        };
        $cell = function ($ref, $v, $style = 0) use ($esc) {
            $s = $style ? ' s="'.$style.'"' : '';
            if (is_int($v) || is_float($v)) { return '<c r="'.$ref.'"'.$s.'><v>'.$v.'</v></c>'; }
            return '<c r="'.$ref.'"'.$s.' t="inlineStr"><is><t xml:space="preserve">'.$esc($v).'</t></is></c>';
        };

        $xml = '';
        $r = 1;
        if ($title !== '') {
            $xml .= '<row r="1">'.$cell('A1', $title, 1).'</row>';
            $r = 2;
        }
        $line = '';
        foreach (array_values($headers) as $i => $h) { $line .= $cell($col($i).$r, $h, 2); }
        $xml .= '<row r="'.$r.'">'.$line.'</row>';
        $headerRow = $r;
        foreach ($rows as $row) {
            $r++;
            $line = '';
            foreach (array_values($row) as $i => $v) { $line .= $cell($col($i).$r, $v); }
            $xml .= '<row r="'.$r.'">'.$line.'</row>';
        }
        $cols = '';
        foreach (array_values($headers) as $i => $h) {
            $cols .= '<col min="'.($i + 1).'" max="'.($i + 1).'" width="'.max(10, min(40, mb_strlen($h) + 6)).'" customWidth="1"/>';
        }
        $sheet = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<sheetViews><sheetView workbookViewId="0"><pane ySplit="'.$headerRow.'" topLeftCell="A'.($headerRow + 1).'" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>'
            .'<cols>'.$cols.'</cols><sheetData>'.$xml.'</sheetData></worksheet>';

        $tmp = tempnam(sys_get_temp_dir(), 'xlsx');
        $zip = new ZipArchive();
        $zip->open($tmp, ZipArchive::OVERWRITE);
        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/><Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/></Types>');
        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>');
        $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Sheet1" sheetId="1" r:id="rId1"/></sheets></workbook>');
        $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/><Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/></Relationships>');
        $zip->addFromString('xl/styles.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><fonts count="3"><font><sz val="11"/><name val="Calibri"/></font><font><b/><sz val="14"/><name val="Calibri"/></font><font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font></fonts><fills count="3"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill><fill><patternFill patternType="solid"><fgColor rgb="FF0891B2"/></patternFill></fill></fills><borders count="1"><border/></borders><cellStyleXfs count="1"><xf/></cellStyleXfs><cellXfs count="3"><xf/><xf fontId="1" applyFont="1"/><xf fontId="2" fillId="2" applyFont="1" applyFill="1"/></cellXfs></styleSheet>');
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheet);
        $zip->close();

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="'.$filename.'.xlsx"');
        header('Content-Length: '.filesize($tmp));
        readfile($tmp);
        @unlink($tmp);
        exit;
    }
}
