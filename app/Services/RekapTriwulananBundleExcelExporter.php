<?php

namespace App\Services;

use ZipArchive;

class RekapTriwulananBundleExcelExporter
{
    public function generate(array $reportData, ?string $namaInstansi = null): string
    {
        $tmpFile = tempnam(sys_get_temp_dir(), 'bundle_rekap_') . '.xlsx';
        $zip = new ZipArchive();
        if ($zip->open($tmpFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Gagal membuat file Excel.');
        }

        $code = $reportData['config']['code'];

        $zip->addFromString('[Content_Types].xml', $this->contentTypesXml());
        $zip->addFromString('_rels/.rels', $this->rootRelsXml());
        $zip->addFromString('xl/_rels/workbook.xml.rels', $this->workbookRelsXml());
        $zip->addFromString('xl/workbook.xml', $this->workbookXml($code));
        $zip->addFromString('xl/styles.xml', $this->stylesXml());
        $zip->addFromString('xl/worksheets/sheet1.xml', $this->sheet1Xml($reportData, $namaInstansi));
        $zip->addFromString('xl/worksheets/sheet2.xml', $this->sheet2Xml($reportData, $namaInstansi));

        $zip->close();

        return $tmpFile;
    }

    private function esc(string $text): string
    {
        return htmlspecialchars($text, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    private function inlineCell(string $ref, string $text, int $style = 0): string
    {
        return '<c r="' . $ref . '" t="inlineStr" s="' . $style . '"><is><t>' . $this->esc($text) . '</t></is></c>';
    }

    private function numCell(string $ref, int|float $val, int $style = 0): string
    {
        return '<c r="' . $ref . '" s="' . $style . '"><v>' . $val . '</v></c>';
    }

    private function formulaCell(string $ref, string $formula, int $style = 0): string
    {
        return '<c r="' . $ref . '" s="' . $style . '"><f>' . $this->esc($formula) . '</f></c>';
    }

    private function sheet1Xml(array $data, ?string $namaInstansi): string
    {
        $cfg = $data['config'];
        $meta = $data['meta'];
        $tahun = $data['tahun'];
        $ruangan = $data['nm_bangsal'];
        $instansi = $namaInstansi ? strtoupper($namaInstansi) . ' | ' : '';
        $mNames = $meta['month_names'];

        $rows = [];
        $rows[] = '<row r="1" ht="26" customHeight="1">' . $this->inlineCell('A1', "REKAPITULASI TRIWULANAN AUDIT BUNDLE PENCEGAHAN {$cfg['code']}", 1) . '</row>';
        $rows[] = '<row r="2" ht="18" customHeight="1">' . $this->inlineCell('A2', "{$instansi}Unit Kerja: Komite PPI Rumah Sakit | Periode: {$meta['label']} Tahun {$tahun} | Ruangan: {$ruangan}", 2) . '</row>';
        $rows[] = '<row r="3" ht="10" customHeight="1"/>';

        $rows[] = '<row r="4" ht="22" customHeight="1">'
            . $this->inlineCell('A4', 'No', 3)
            . $this->inlineCell('B4', "Elemen Bundle Pencegahan {$cfg['code']} (Standar SiHAI's)", 3)
            . $this->inlineCell('C4', $mNames[0], 3) . $this->inlineCell('D4', '', 3)
            . $this->inlineCell('E4', $mNames[1], 3) . $this->inlineCell('F4', '', 3)
            . $this->inlineCell('G4', $mNames[2], 3) . $this->inlineCell('H4', '', 3)
            . $this->inlineCell('I4', 'Total Triwulan', 3) . $this->inlineCell('J4', '', 3)
            . $this->inlineCell('K4', 'Capaian (%)', 3)
            . '</row>';

        $rows[] = '<row r="5" ht="20" customHeight="1">'
            . $this->inlineCell('A5', '', 3) . $this->inlineCell('B5', '', 3)
            . $this->inlineCell('C5', 'Ya', 3) . $this->inlineCell('D5', 'Total Dinilai', 3)
            . $this->inlineCell('E5', 'Ya', 3) . $this->inlineCell('F5', 'Total Dinilai', 3)
            . $this->inlineCell('G5', 'Ya', 3) . $this->inlineCell('H5', 'Total Dinilai', 3)
            . $this->inlineCell('I5', 'Total Ya', 3) . $this->inlineCell('J5', 'Total Dinilai', 3)
            . $this->inlineCell('K5', '', 3)
            . '</row>';

        $r = 6;
        $firstDataRow = 6;
        $merges = [
            'A1:K1', 'A2:K2',
            'A4:A5', 'B4:B5', 'C4:D4', 'E4:F4', 'G4:H4', 'I4:J4', 'K4:K5',
        ];
        $sumRows = [];

        if (isset($data['elemenBundle']['pemasangan'], $data['elemenBundle']['perawatan'])) {
            foreach (['pemasangan', 'perawatan'] as $gKey) {
                $gTitle = $data['elemenBundle']['group_titles'][$gKey] ?? strtoupper($gKey);
                $rows[] = '<row r="' . $r . '" ht="20" customHeight="1">' . $this->inlineCell("A{$r}", $gTitle, 4) . '</row>';
                $merges[] = "A{$r}:K{$r}";
                $r++;

                $gStart = $r;
                foreach ($data['elemenBundle'][$gKey] as $item) {
                    $pctStyle = $item['capaian'] >= 85 ? 7 : 8;
                    $rows[] = '<row r="' . $r . '" ht="20" customHeight="1">'
                        . $this->numCell("A{$r}", $item['no'], 5)
                        . $this->inlineCell("B{$r}", $item['label'], 6)
                        . $this->numCell("C{$r}", $item['m1_ya'], 5)
                        . $this->numCell("D{$r}", $item['m1_total'], 5)
                        . $this->numCell("E{$r}", $item['m2_ya'], 5)
                        . $this->numCell("F{$r}", $item['m2_total'], 5)
                        . $this->numCell("G{$r}", $item['m3_ya'], 5)
                        . $this->numCell("H{$r}", $item['m3_total'], 5)
                        . $this->formulaCell("I{$r}", "C{$r}+E{$r}+G{$r}", 5)
                        . $this->formulaCell("J{$r}", "D{$r}+F{$r}+H{$r}", 5)
                        . $this->formulaCell("K{$r}", "IF(J{$r}=0,0,I{$r}/J{$r})", $pctStyle)
                        . '</row>';
                    $r++;
                }
                if ($r > $gStart) {
                    $gEnd = $r - 1;
                    $sumRows[] = [$gStart, $gEnd];
                    $gt = $data['elemenBundle']['group_totals'][$gKey] ?? null;
                    $gtPctStyle = ($gt && $gt['capaian'] >= 85) ? 7 : 8;
                    $subLabel = $gKey === 'pemasangan' ? 'SUBTOTAL BUNDLE PEMASANGAN' : 'SUBTOTAL BUNDLE PERAWATAN';
                    $rows[] = '<row r="' . $r . '" ht="20" customHeight="1">'
                        . $this->inlineCell("A{$r}", $subLabel, 9)
                        . $this->inlineCell("B{$r}", '', 9)
                        . $this->formulaCell("C{$r}", "SUM(C{$gStart}:C{$gEnd})", 9)
                        . $this->formulaCell("D{$r}", "SUM(D{$gStart}:D{$gEnd})", 9)
                        . $this->formulaCell("E{$r}", "SUM(E{$gStart}:E{$gEnd})", 9)
                        . $this->formulaCell("F{$r}", "SUM(F{$gStart}:F{$gEnd})", 9)
                        . $this->formulaCell("G{$r}", "SUM(G{$gStart}:G{$gEnd})", 9)
                        . $this->formulaCell("H{$r}", "SUM(H{$gStart}:H{$gEnd})", 9)
                        . $this->formulaCell("I{$r}", "SUM(I{$gStart}:I{$gEnd})", 9)
                        . $this->formulaCell("J{$r}", "SUM(J{$gStart}:J{$gEnd})", 9)
                        . $this->formulaCell("K{$r}", "IF(J{$r}=0,0,I{$r}/J{$r})", $gtPctStyle)
                        . '</row>';
                    $merges[] = "A{$r}:B{$r}";
                    $r++;
                }
            }
        } else {
            foreach ($data['elemenBundle']['items'] as $item) {
                $pctStyle = $item['capaian'] >= 85 ? 7 : 8;
                $rows[] = '<row r="' . $r . '" ht="20" customHeight="1">'
                    . $this->numCell("A{$r}", $item['no'], 5)
                    . $this->inlineCell("B{$r}", $item['label'], 6)
                    . $this->numCell("C{$r}", $item['m1_ya'], 5)
                    . $this->numCell("D{$r}", $item['m1_total'], 5)
                    . $this->numCell("E{$r}", $item['m2_ya'], 5)
                    . $this->numCell("F{$r}", $item['m2_total'], 5)
                    . $this->numCell("G{$r}", $item['m3_ya'], 5)
                    . $this->numCell("H{$r}", $item['m3_total'], 5)
                    . $this->formulaCell("I{$r}", "C{$r}+E{$r}+G{$r}", 5)
                    . $this->formulaCell("J{$r}", "D{$r}+F{$r}+H{$r}", 5)
                    . $this->formulaCell("K{$r}", "IF(J{$r}=0,0,I{$r}/J{$r})", $pctStyle)
                    . '</row>';
                $r++;
            }
            $sumRows[] = [$firstDataRow, max($firstDataRow, $r - 1)];
        }

        $sumExpr = fn (string $col): string => 'SUM(' . implode(',', array_map(fn (array $rng) => "{$col}{$rng[0]}:{$col}{$rng[1]}", $sumRows)) . ')';
        $totPctStyle = $data['elemenBundle']['totals']['capaian'] >= 85 ? 7 : 8;
        $rows[] = '<row r="' . $r . '" ht="22" customHeight="1">'
            . $this->inlineCell("A{$r}", 'TOTAL KESELURUHAN ITEM PENILAIAN', 9)
            . $this->inlineCell("B{$r}", '', 9)
            . $this->formulaCell("C{$r}", $sumExpr('C'), 9)
            . $this->formulaCell("D{$r}", $sumExpr('D'), 9)
            . $this->formulaCell("E{$r}", $sumExpr('E'), 9)
            . $this->formulaCell("F{$r}", $sumExpr('F'), 9)
            . $this->formulaCell("G{$r}", $sumExpr('G'), 9)
            . $this->formulaCell("H{$r}", $sumExpr('H'), 9)
            . $this->formulaCell("I{$r}", $sumExpr('I'), 9)
            . $this->formulaCell("J{$r}", $sumExpr('J'), 9)
            . $this->formulaCell("K{$r}", "IF(J{$r}=0,0,I{$r}/J{$r})", $totPctStyle)
            . '</row>';

        $noteStart = $r + 2;
        $rows[] = '<row r="' . $noteStart . '">' . $this->inlineCell("A{$noteStart}", 'Petunjuk & Standar Nasional (Kemenkes RI / PMK No. 27 Tahun 2017):', 4) . '</row>';
        $rows[] = '<row r="' . ($noteStart + 1) . '">' . $this->inlineCell('A' . ($noteStart + 1), "1. Standar Nasional Kepatuhan Bundle {$cfg['code']} adalah >= 85%.", 2) . '</row>';
        $rows[] = '<row r="' . ($noteStart + 2) . '">' . $this->inlineCell('A' . ($noteStart + 2), "2. Sumber data ditarik otomatis dari Sistem Informasi HAIs (SiHAI's).", 2) . '</row>';

        $merges[] = "A{$r}:B{$r}";

        $cols = '<cols>'
            . '<col min="1" max="1" width="6" customWidth="1"/>'
            . '<col min="2" max="2" width="54" customWidth="1"/>'
            . '<col min="3" max="10" width="13" customWidth="1"/>'
            . '<col min="11" max="11" width="14" customWidth="1"/>'
            . '</cols>';

        return $this->wrapWorksheet($cols, implode('', $rows), $merges);
    }

    private function sheet2Xml(array $data, ?string $namaInstansi): string
    {
        $cfg = $data['config'];
        $meta = $data['meta'];
        $tahun = $data['tahun'];
        $instansi = $namaInstansi ? strtoupper($namaInstansi) . ' | ' : '';
        $threshold = $cfg['rate_threshold'];
        $multiplier = $cfg['rate_multiplier'];

        $rows = [];
        $rows[] = '<row r="1" ht="26" customHeight="1">' . $this->inlineCell('A1', "REKAPITULASI KEPATUHAN BUNDLE & KOMPARASI INCIDENCE RATE {$cfg['code']} PER RUANGAN", 1) . '</row>';
        $rows[] = '<row r="2" ht="18" customHeight="1">' . $this->inlineCell('A2', "{$instansi}Analisis Korelasi Indikator Proses vs Outcome ({$cfg['outcome_label']}) | Periode: {$meta['label']} Tahun {$tahun}", 2) . '</row>';
        $rows[] = '<row r="3" ht="10" customHeight="1"/>';

        $rows[] = '<row r="4" ht="22" customHeight="1">'
            . $this->inlineCell('A4', 'No', 3)
            . $this->inlineCell('B4', 'Nama Ruangan / Unit Perawatan', 3)
            . $this->inlineCell('C4', "Audit Kepatuhan Bundle {$cfg['code']} (Indikator Proses)", 3)
            . $this->inlineCell('D4', '', 3) . $this->inlineCell('E4', '', 3) . $this->inlineCell('F4', '', 3)
            . $this->inlineCell('G4', "Surveilans Kejadian {$cfg['outcome_label']} (Indikator Outcome)", 3)
            . $this->inlineCell('H4', '', 3) . $this->inlineCell('I4', '', 3)
            . $this->inlineCell('J4', 'Status Evaluasi & Keterangan', 3)
            . '</row>';

        $rows[] = '<row r="5" ht="20" customHeight="1">'
            . $this->inlineCell('A5', '', 3) . $this->inlineCell('B5', '', 3)
            . $this->inlineCell('C5', 'Jml Observasi', 3)
            . $this->inlineCell('D5', "Total Item 'Ya'", 3)
            . $this->inlineCell('E5', 'Total Item Dinilai', 3)
            . $this->inlineCell('F5', 'Kepatuhan (%)', 3)
            . $this->inlineCell('G5', "Kasus {$cfg['outcome_label']}", 3)
            . $this->inlineCell('H5', $cfg['denom_label'], 3)
            . $this->inlineCell('I5', "Rate ({$cfg['rate_unit']})", 3)
            . $this->inlineCell('J5', '', 3)
            . '</row>';

        $r = 6;
        $firstDataRow = 6;
        foreach ($data['komparasiRuangan']['rows'] as $item) {
            $pctStyle = $item['total_dinilai'] === 0 ? 7 : ($item['kepatuhan'] >= 85 ? 7 : 8);
            $rateStyle = $item['incidence_rate'] < $threshold ? 10 : 11;
            $statusExpr = "IF(AND(E{$r}=0,H{$r}=0),\"Belum Ada Data\",IF(AND(F{$r}>=0.85,I{$r}<{$threshold}),\"Memenuhi Standar (Optimal)\",IF(AND(F{$r}>=0.85,I{$r}>={$threshold}),\"Perlu Validasi Audit (Kepatuhan Tinggi, {$cfg['short_label']} Tinggi)\",IF(AND(F{$r}<0.85,I{$r}>={$threshold}),\"Prioritas Intervensi PDCA (Kepatuhan Rendah & {$cfg['short_label']} Tinggi)\",\"Perlu Peningkatan Kepatuhan Bundle (<85%)\"))))";

            $rows[] = '<row r="' . $r . '" ht="20" customHeight="1">'
                . $this->numCell("A{$r}", $item['no'], 5)
                . $this->inlineCell("B{$r}", $item['nm_bangsal'], 6)
                . $this->numCell("C{$r}", $item['jml_observasi'], 5)
                . $this->numCell("D{$r}", $item['total_ya'], 5)
                . $this->numCell("E{$r}", $item['total_dinilai'], 5)
                . $this->formulaCell("F{$r}", "IF(E{$r}=0,0,D{$r}/E{$r})", $pctStyle)
                . $this->numCell("G{$r}", $item['kasus_count'], 5)
                . $this->numCell("H{$r}", $item['denom_count'], 5)
                . $this->formulaCell("I{$r}", "IF(H{$r}=0,0,(G{$r}/H{$r})*{$multiplier})", $rateStyle)
                . $this->formulaCell("J{$r}", $statusExpr, 6)
                . '</row>';
            $r++;
        }

        $lastDataRow = max($firstDataRow, $r - 1);
        $totPctStyle = $data['komparasiRuangan']['totals']['kepatuhan'] >= 85 ? 7 : 8;
        $totRateStyle = $data['komparasiRuangan']['totals']['incidence_rate'] < $threshold ? 10 : 11;

        $rows[] = '<row r="' . $r . '" ht="22" customHeight="1">'
            . $this->inlineCell("A{$r}", 'TOTAL / RATA-RATA RUMAH SAKIT', 9)
            . $this->inlineCell("B{$r}", '', 9)
            . $this->formulaCell("C{$r}", "SUM(C{$firstDataRow}:C{$lastDataRow})", 9)
            . $this->formulaCell("D{$r}", "SUM(D{$firstDataRow}:D{$lastDataRow})", 9)
            . $this->formulaCell("E{$r}", "SUM(E{$firstDataRow}:E{$lastDataRow})", 9)
            . $this->formulaCell("F{$r}", "IF(E{$r}=0,0,D{$r}/E{$r})", $totPctStyle)
            . $this->formulaCell("G{$r}", "SUM(G{$firstDataRow}:G{$lastDataRow})", 9)
            . $this->formulaCell("H{$r}", "SUM(H{$firstDataRow}:H{$lastDataRow})", 9)
            . $this->formulaCell("I{$r}", "IF(H{$r}=0,0,(G{$r}/H{$r})*{$multiplier})", $totRateStyle)
            . $this->formulaCell("J{$r}", "IF(AND(E{$r}=0,H{$r}=0),\"Belum Ada Data\",IF(AND(F{$r}>=0.85,I{$r}<{$threshold}),\"Target Nasional Tercapai\",\"Perlu Evaluasi Lanjutan\"))", 9)
            . '</row>';

        $noteStart = $r + 2;
        $rows[] = '<row r="' . $noteStart . '">' . $this->inlineCell("A{$noteStart}", 'Keterangan Rumus & Ambang Batas Nasional (Kemenkes RI):', 4) . '</row>';
        $rows[] = '<row r="' . ($noteStart + 1) . '">' . $this->inlineCell('A' . ($noteStart + 1), "• Persentase Kepatuhan Bundle = (Total Item 'Ya' / Total Item Dinilai) x 100%  -->  Standar Nasional: >= 85%", 2) . '</row>';
        $rows[] = '<row r="' . ($noteStart + 2) . '">' . $this->inlineCell('A' . ($noteStart + 2), "• Incidence Rate {$cfg['outcome_label']} ({$cfg['rate_unit']}) = (Kasus {$cfg['outcome_label']} / {$cfg['denom_label']}) x {$multiplier}  -->  Standar Nasional: {$cfg['rate_threshold_label']}", 2) . '</row>';

        $merges = [
            'A1:J1', 'A2:J2',
            'A4:A5', 'B4:B5', 'C4:F4', 'G4:I4', 'J4:J5',
            "A{$r}:B{$r}",
        ];

        $cols = '<cols>'
            . '<col min="1" max="1" width="6" customWidth="1"/>'
            . '<col min="2" max="2" width="32" customWidth="1"/>'
            . '<col min="3" max="9" width="16" customWidth="1"/>'
            . '<col min="10" max="10" width="44" customWidth="1"/>'
            . '</cols>';

        return $this->wrapWorksheet($cols, implode('', $rows), $merges);
    }

    private function emptyStyledRow(string $fromCol, string $toCol, int $rowNum, int $style): string
    {
        $out = '';
        for ($ord = ord($fromCol); $ord <= ord($toCol); $ord++) {
            $out .= $this->inlineCell(chr($ord) . $rowNum, '', $style);
        }

        return $out;
    }

    private function wrapWorksheet(string $cols, string $sheetData, array $merges): string
    {
        $mergeXml = '<mergeCells count="' . count($merges) . '">'
            . implode('', array_map(fn (string $m) => '<mergeCell ref="' . $m . '"/>', $merges))
            . '</mergeCells>';

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . $cols
            . '<sheetData>' . $sheetData . '</sheetData>'
            . $mergeXml
            . '</worksheet>';
    }

    private function contentTypesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet2.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '</Types>';
    }

    private function rootRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';
    }

    private function workbookRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet2.xml"/>'
            . '<Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';
    }

    private function workbookXml(string $code): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets>'
            . '<sheet name="1_Elemen_Bundle_' . $this->esc($code) . '" sheetId="1" r:id="rId1"/>'
            . '<sheet name="2_Komparasi_Ruangan" sheetId="2" r:id="rId2"/>'
            . '</sheets>'
            . '</workbook>';
    }

    private function stylesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<numFmts count="2">'
            . '<numFmt numFmtId="164" formatCode="0.0%"/>'
            . '<numFmt numFmtId="165" formatCode="0.00"/>'
            . '</numFmts>'
            . '<fonts count="6">'
            . '<font><sz val="10"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="13"/><color rgb="FF0F172A"/><name val="Calibri"/></font>'
            . '<font><sz val="9"/><color rgb="FF475569"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="10"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="10"/><color rgb="FF1E3A8A"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="10"/><color rgb="FF0F172A"/><name val="Calibri"/></font>'
            . '</fonts>'
            . '<fills count="6">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF1E3A8A"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFDBEAFE"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFDCFCE7"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFFEE2E2"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="2">'
            . '<border><left/><right/><top/><bottom/><diagonal/></border>'
            . '<border><left style="thin"><color rgb="FFCBD5E1"/></left><right style="thin"><color rgb="FFCBD5E1"/></right><top style="thin"><color rgb="FFCBD5E1"/></top><bottom style="thin"><color rgb="FFCBD5E1"/></bottom></border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="12">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0"><alignment horizontal="left" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="2" fillId="0" borderId="0" xfId="0"><alignment horizontal="left" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="3" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="4" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="164" fontId="5" fillId="4" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="164" fontId="5" fillId="5" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="5" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="165" fontId="5" fillId="4" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="165" fontId="5" fillId="5" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '</cellXfs>'
            . '</styleSheet>';
    }
}
