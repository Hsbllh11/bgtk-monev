<?php

namespace App\Support;

/**
 * Penulis XLSX, CSV, dan ZIP sederhana tanpa library eksternal.
 */
class TableFile
{
    // ------------------------------------------------------------------
    // XLSX
    // ------------------------------------------------------------------

    /** @param array<string, array{headers: array, rows: array}> $sheets */
    public static function xlsx(array $sheets): string
    {
        $files = [];
        $nama = [];
        $i = 0;

        foreach ($sheets as $judul => $sheet) {
            $i++;
            $nama[$i] = self::namaSheet((string) $judul, $nama);
            $files["xl/worksheets/sheet{$i}.xml"] = self::sheetXml($sheet['headers'], $sheet['rows']);
        }

        $jumlah = $i;

        $overrides = '';
        $sheetTags = '';
        $relSheets = '';
        foreach ($nama as $n => $judul) {
            $overrides .= '<Override PartName="/xl/worksheets/sheet' . $n . '.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
            $sheetTags .= '<sheet name="' . self::esc($judul) . '" sheetId="' . $n . '" r:id="rId' . $n . '"/>';
            $relSheets .= '<Relationship Id="rId' . $n . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet' . $n . '.xml"/>';
        }

        $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';

        $paket = [
            '[Content_Types].xml' => $xml
                . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
                . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
                . '<Default Extension="xml" ContentType="application/xml"/>'
                . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
                . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
                . $overrides
                . '</Types>',

            '_rels/.rels' => $xml
                . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
                . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
                . '</Relationships>',

            'xl/workbook.xml' => $xml
                . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
                . '<sheets>' . $sheetTags . '</sheets></workbook>',

            'xl/_rels/workbook.xml.rels' => $xml
                . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
                . $relSheets
                . '<Relationship Id="rId' . ($jumlah + 1) . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
                . '</Relationships>',

            'xl/styles.xml' => $xml
                . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
                . '<fonts count="2"><font><sz val="11"/><name val="Calibri"/></font><font><b/><sz val="11"/><name val="Calibri"/></font></fonts>'
                . '<fills count="3"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill>'
                . '<fill><patternFill patternType="solid"><fgColor rgb="FFDBE7FE"/><bgColor indexed="64"/></patternFill></fill></fills>'
                . '<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
                . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
                . '<cellXfs count="2"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
                . '<xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/></cellXfs>'
                . '<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
                . '</styleSheet>',
        ];

        return self::zip($paket + $files);
    }

    private static function sheetXml(array $headers, array $rows): string
    {
        $jmlKol = max(1, count($headers));
        $akhir = self::kolom($jmlKol);

        $x = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<sheetViews><sheetView workbookViewId="0">'
            . '<pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/>'
            . '<selection pane="bottomLeft"/></sheetView></sheetViews>'
            . '<sheetFormatPr defaultRowHeight="15"/>'
            . '<cols><col min="1" max="' . $jmlKol . '" width="16" customWidth="1"/></cols>'
            . '<sheetData>';

        $x .= '<row r="1">';
        foreach (array_values($headers) as $c => $h) {
            $x .= self::sel($c, 1, $h, true);
        }
        $x .= '</row>';

        $r = 2;
        foreach ($rows as $baris) {
            $x .= '<row r="' . $r . '">';
            foreach (array_values($baris) as $c => $v) {
                $x .= self::sel($c, $r, $v);
            }
            $x .= '</row>';
            $r++;
        }

        return $x . '</sheetData><autoFilter ref="A1:' . $akhir . '1"/></worksheet>';
    }

    private static function sel(int $c, int $r, $v, bool $header = false): string
    {
        if ($v === null || $v === '') {
            return '';
        }

        $ref = self::kolom($c + 1) . $r;

        if (is_int($v) || (is_float($v) && is_finite($v))) {
            return '<c r="' . $ref . '"><v>' . $v . '</v></c>';
        }

        $teks = self::esc(mb_substr((string) $v, 0, 32000));

        return '<c r="' . $ref . '"' . ($header ? ' s="1"' : '') . ' t="inlineStr"><is><t xml:space="preserve">'
            . $teks . '</t></is></c>';
    }

    private static function kolom(int $n): string
    {
        $s = '';
        while ($n > 0) {
            $m = ($n - 1) % 26;
            $s = chr(65 + $m) . $s;
            $n = intdiv($n - 1, 26);
        }

        return $s;
    }

    private static function namaSheet(string $judul, array $sudah): string
    {
        $judul = trim(preg_replace('/[\[\]\:\*\?\/\\\\]/', ' ', $judul)) ?: 'Sheet';
        $judul = mb_substr($judul, 0, 31);
        $asli = $judul;
        $n = 2;

        while (in_array(mb_strtolower($judul), array_map('mb_strtolower', $sudah), true)) {
            $judul = mb_substr($asli, 0, 28) . ' ' . $n++;
        }

        return $judul;
    }

    private static function esc(string $s): string
    {
        // Buang karakter yang tidak valid di XML 1.0.
        $s = preg_replace('/[^\x{9}\x{A}\x{D}\x{20}-\x{D7FF}\x{E000}-\x{FFFD}\x{10000}-\x{10FFFF}]/u', '', $s) ?? '';

        return htmlspecialchars($s, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    // ------------------------------------------------------------------
    // CSV (pemisah ';' dan BOM UTF-8 agar rapi di Excel regional Indonesia)
    // ------------------------------------------------------------------

    public static function csv(array $headers, array $rows): string
    {
        $out = "\xEF\xBB\xBF" . self::barisCsv($headers);

        foreach ($rows as $baris) {
            $out .= self::barisCsv($baris);
        }

        return $out;
    }

    private static function barisCsv(array $baris): string
    {
        return implode(';', array_map(function ($v) {
            if ($v === null || $v === '') {
                return '';
            }
            if (is_int($v) || is_float($v)) {
                return (string) $v;
            }

            $s = (string) $v;

            // Cegah formula injection saat dibuka di Excel.
            if (preg_match('/^[=+\-@\t\r]/', $s)) {
                $s = "'" . $s;
            }

            return '"' . str_replace('"', '""', $s) . '"';
        }, array_values($baris))) . "\r\n";
    }

    // ------------------------------------------------------------------
    // ZIP
    // ------------------------------------------------------------------

    /** @param array<string, string> $files nama file => isi */
    public static function zip(array $files): string
    {
        $data = '';
        $central = '';
        $jumlah = 0;

        foreach ($files as $nama => $isi) {
            $nama = (string) $nama;
            $crc = crc32($isi);
            $ukuran = strlen($isi);

            $metode = 0;
            $paket = $isi;
            if (function_exists('gzdeflate')) {
                $deflate = gzdeflate($isi, 6);
                if ($deflate !== false) {
                    $paket = $deflate;
                    $metode = 8;
                }
            }

            $kecil = strlen($paket);
            $offset = strlen($data);

            // Tanggal/waktu DOS tetap (1980-01-01 00:00); flag 0x0800 = nama file UTF-8.
            $data .= pack('VvvvvvVVVvv', 0x04034b50, 20, 0x0800, $metode, 0, 33, $crc, $kecil, $ukuran, strlen($nama), 0)
                . $nama . $paket;

            $central .= pack(
                'VvvvvvvVVVvvvvvVV',
                0x02014b50, 20, 20, 0x0800, $metode, 0, 33,
                $crc, $kecil, $ukuran, strlen($nama), 0, 0, 0, 0, 0, $offset
            ) . $nama;

            $jumlah++;
        }

        return $data . $central
            . pack('VvvvvVVv', 0x06054b50, 0, 0, $jumlah, $jumlah, strlen($central), strlen($data), 0);
    }
}