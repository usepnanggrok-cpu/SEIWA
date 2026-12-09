<?php

/**
 * File: app/Services/ExcelXmlBuilder.php
 * Fungsi: Builder dokumen Excel SpreadsheetML (.xls) native
 * Deskripsi: Menghasilkan file Excel berstandar Microsoft Office XML dengan styling presisi, lebar kolom proporsional, dan kompatibel penuh di Excel serta WPS Office.
 */

namespace App\Services;

class ExcelXmlBuilder
{
    public static function escape(?string $value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    /**
     * Build a complete SpreadsheetML 2003 (.xls) workbook string.
     *
     * @param  string  $sheetName  Sanitized worksheet tab name (max 31 chars)
     * @param  string  $title      Main navy title banner
     * @param  array<int, array{label:string, value:string, span?:int}>  $metaItems
     * @param  array<int, array{label:string, value:string, style?:string, span?:int}>  $kpiItems
     * @param  array<int, array{title:string, width:int}>  $columns
     * @param  array<int, array<int, array{value:mixed, type?:'String'|'Number', style?:string}>>  $rows
     * @param  array<int, array{value:mixed, type?:'String'|'Number', style?:string, merge?:int}>|null  $totalRow
     */
    public static function build(
        string $sheetName,
        string $title,
        array $metaItems,
        array $kpiItems,
        array $columns,
        array $rows,
        ?array $totalRow = null,
        string $headerStyle = 'HeaderNavy'
    ): string {
        $totalCols = count($columns);
        $safeSheet = self::escape(mb_substr(preg_replace('/[\\\\\/\?\*\[\]:]/', '-', $sheetName), 0, 31));

        $colXml = '';
        foreach ($columns as $idx => $col) {
            $colXml .= '<Column ss:Index="'.($idx + 1).'" ss:AutoFitWidth="0" ss:Width="'.(int) $col['width'].'"/>';
        }

        // Row 1: Title Banner
        $rowsXml = '<Row ss:Height="30">'
            .'<Cell ss:MergeAcross="'.($totalCols - 1).'" ss:StyleID="TitleBanner">'
            .'<Data ss:Type="String">'.self::escape($title).'</Data>'
            .'</Cell></Row>';

        // Row 2: Metadata Bar (Waktu Cetak, Dicetak Oleh, Periode)
        if (! empty($metaItems)) {
            $rowsXml .= '<Row ss:Height="20">';
            $usedCols = 0;
            foreach ($metaItems as $i => $meta) {
                $span = $meta['span'] ?? max(2, (int) floor($totalCols / count($metaItems)));
                if ($i === count($metaItems) - 1) {
                    $span = max(1, $totalCols - $usedCols);
                }
                $mergeAttr = $span > 1 ? ' ss:MergeAcross="'.($span - 1).'"' : '';
                $text = $meta['label'].': '.$meta['value'];
                $rowsXml .= '<Cell'.$mergeAttr.' ss:StyleID="MetaBar"><Data ss:Type="String">'.self::escape($text).'</Data></Cell>';
                $usedCols += $span;
            }
            $rowsXml .= '</Row>';
        }

        // Row 3-4: Executive KPI Summary Cards
        if (! empty($kpiItems)) {
            $kpiLabelRow = '<Row ss:Height="17">';
            $kpiValRow = '<Row ss:Height="23">';
            $usedCols = 0;
            foreach ($kpiItems as $i => $kpi) {
                $span = $kpi['span'] ?? max(2, (int) floor($totalCols / count($kpiItems)));
                if ($i === count($kpiItems) - 1) {
                    $span = max(1, $totalCols - $usedCols);
                }
                $mergeAttr = $span > 1 ? ' ss:MergeAcross="'.($span - 1).'"' : '';
                $valStyle = $kpi['style'] ?? 'KpiValNavy';
                $kpiLabelRow .= '<Cell'.$mergeAttr.' ss:StyleID="KpiLabel"><Data ss:Type="String">'.self::escape($kpi['label']).'</Data></Cell>';
                $kpiValRow .= '<Cell'.$mergeAttr.' ss:StyleID="'.$valStyle.'"><Data ss:Type="String">'.self::escape($kpi['value']).'</Data></Cell>';
                $usedCols += $span;
            }
            $kpiLabelRow .= '</Row>';
            $kpiValRow .= '</Row>';
            $rowsXml .= $kpiLabelRow.$kpiValRow;
        }

        // Blank Spacer Row
        $rowsXml .= '<Row ss:Height="10"><Cell ss:MergeAcross="'.($totalCols - 1).'" ss:StyleID="Spacer"><Data ss:Type="String"></Data></Cell></Row>';

        // Table Header Row
        $rowsXml .= '<Row ss:Height="26">';
        foreach ($columns as $col) {
            $rowsXml .= '<Cell ss:StyleID="'.$headerStyle.'"><Data ss:Type="String">'.self::escape($col['title']).'</Data></Cell>';
        }
        $rowsXml .= '</Row>';

        // Data Rows
        foreach ($rows as $row) {
            $rowsXml .= '<Row ss:AutoFitHeight="1" ss:Height="22">';
            foreach ($row as $cell) {
                $type = $cell['type'] ?? 'String';
                $style = $cell['style'] ?? 'CellLeft';
                $val = $type === 'Number'
                    ? (is_numeric($cell['value']) ? $cell['value'] : 0)
                    : self::escape((string) ($cell['value'] ?? '-'));
                $rowsXml .= '<Cell ss:StyleID="'.$style.'"><Data ss:Type="'.$type.'">'.$val.'</Data></Cell>';
            }
            $rowsXml .= '</Row>';
        }

        // Optional Total Footer Row
        if (! empty($totalRow)) {
            $rowsXml .= '<Row ss:Height="24">';
            foreach ($totalRow as $cell) {
                $type = $cell['type'] ?? 'String';
                $style = $cell['style'] ?? 'TotalNavy';
                $mergeAttr = ! empty($cell['merge']) && $cell['merge'] > 1
                    ? ' ss:MergeAcross="'.((int) $cell['merge'] - 1).'"'
                    : '';
                $val = $type === 'Number'
                    ? (is_numeric($cell['value']) ? $cell['value'] : 0)
                    : self::escape((string) ($cell['value'] ?? ''));
                $rowsXml .= '<Cell'.$mergeAttr.' ss:StyleID="'.$style.'"><Data ss:Type="'.$type.'">'.$val.'</Data></Cell>';
            }
            $rowsXml .= '</Row>';
        }

        return '<?xml version="1.0" encoding="UTF-8"?>'."\n"
            .'<?mso-application progid="Excel.Sheet"?>'."\n"
            .'<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"'
            .' xmlns:o="urn:schemas-microsoft-com:office:office"'
            .' xmlns:x="urn:schemas-microsoft-com:office:excel"'
            .' xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">'
            .'<Styles>'
            .self::stylesXml()
            .'</Styles>'
            .'<Worksheet ss:Name="'.$safeSheet.'">'
            .'<Table ss:ExpandedColumnCount="'.$totalCols.'" x:FullColumns="1" x:FullRows="1">'
            .$colXml
            .$rowsXml
            .'</Table>'
            .'<WorksheetOptions xmlns="urn:schemas-microsoft-com:office:excel">'
            .'<PageSetup><Layout x:Orientation="Landscape"/></PageSetup>'
            .'<FitToPage/>'
            .'<Print><FitWidth>1</FitWidth><FitHeight>0</FitHeight></Print>'
            .'</WorksheetOptions>'
            .'</Worksheet>'
            .'</Workbook>';
    }

    private static function stylesXml(): string
    {
        $borderThin = '<Borders>'
            .'<Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#CBD5E1"/>'
            .'<Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#CBD5E1"/>'
            .'<Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#CBD5E1"/>'
            .'<Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#CBD5E1"/>'
            .'</Borders>';

        $borderHeader = '<Borders>'
            .'<Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="2" ss:Color="#00A3E0"/>'
            .'<Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#004B7A"/>'
            .'<Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#004B7A"/>'
            .'<Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#002947"/>'
            .'</Borders>';

        return '<Style ss:ID="Default" ss:Name="Normal"><Alignment ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="10" ss:Color="#1E293B"/></Style>'
            .'<Style ss:ID="TitleBanner"><Alignment ss:Horizontal="Left" ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="13" ss:Bold="1" ss:Color="#FFFFFF"/><Interior ss:Color="#003B64" ss:Pattern="Solid"/></Style>'
            .'<Style ss:ID="MetaBar"><Alignment ss:Horizontal="Left" ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="9.5" ss:Bold="1" ss:Color="#003B64"/><Interior ss:Color="#E0F2FE" ss:Pattern="Solid"/>'.$borderThin.'</Style>'
            .'<Style ss:ID="KpiLabel"><Alignment ss:Horizontal="Center" ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="8.5" ss:Bold="1" ss:Color="#475569"/><Interior ss:Color="#F1F5F9" ss:Pattern="Solid"/>'.$borderThin.'</Style>'
            .'<Style ss:ID="KpiValNavy"><Alignment ss:Horizontal="Center" ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="11" ss:Bold="1" ss:Color="#003B64"/><Interior ss:Color="#FFFFFF" ss:Pattern="Solid"/>'.$borderThin.'</Style>'
            .'<Style ss:ID="KpiValOk"><Alignment ss:Horizontal="Center" ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="11" ss:Bold="1" ss:Color="#166534"/><Interior ss:Color="#F0FDF4" ss:Pattern="Solid"/>'.$borderThin.'</Style>'
            .'<Style ss:ID="KpiValNg"><Alignment ss:Horizontal="Center" ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="11" ss:Bold="1" ss:Color="#991B1B"/><Interior ss:Color="#FEF2F2" ss:Pattern="Solid"/>'.$borderThin.'</Style>'
            .'<Style ss:ID="KpiValWarn"><Alignment ss:Horizontal="Center" ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="11" ss:Bold="1" ss:Color="#B45309"/><Interior ss:Color="#FFFBEB" ss:Pattern="Solid"/>'.$borderThin.'</Style>'
            .'<Style ss:ID="Spacer"><Interior ss:Color="#FFFFFF" ss:Pattern="Solid"/></Style>'
            .'<Style ss:ID="HeaderNavy"><Alignment ss:Horizontal="Center" ss:Vertical="Center" ss:WrapText="1"/><Font ss:FontName="Calibri" ss:Size="10" ss:Bold="1" ss:Color="#FFFFFF"/><Interior ss:Color="#003B64" ss:Pattern="Solid"/>'.$borderHeader.'</Style>'
            .'<Style ss:ID="HeaderRed"><Alignment ss:Horizontal="Center" ss:Vertical="Center" ss:WrapText="1"/><Font ss:FontName="Calibri" ss:Size="10" ss:Bold="1" ss:Color="#FFFFFF"/><Interior ss:Color="#991B1B" ss:Pattern="Solid"/>'.$borderThin.'</Style>'
            .'<Style ss:ID="CellCenter"><Alignment ss:Horizontal="Center" ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="9.5" ss:Color="#334155"/><Interior ss:Color="#FFFFFF" ss:Pattern="Solid"/>'.$borderThin.'</Style>'
            .'<Style ss:ID="CellCenterAlt"><Alignment ss:Horizontal="Center" ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="9.5" ss:Color="#334155"/><Interior ss:Color="#F8FAFC" ss:Pattern="Solid"/>'.$borderThin.'</Style>'
            .'<Style ss:ID="CellCode"><Alignment ss:Horizontal="Center" ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="9.5" ss:Bold="1" ss:Color="#005B94"/><Interior ss:Color="#FFFFFF" ss:Pattern="Solid"/>'.$borderThin.'</Style>'
            .'<Style ss:ID="CellCodeAlt"><Alignment ss:Horizontal="Center" ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="9.5" ss:Bold="1" ss:Color="#005B94"/><Interior ss:Color="#F8FAFC" ss:Pattern="Solid"/>'.$borderThin.'</Style>'
            .'<Style ss:ID="CellLeft"><Alignment ss:Horizontal="Left" ss:Vertical="Center" ss:WrapText="1"/><Font ss:FontName="Calibri" ss:Size="9.5" ss:Color="#1E293B"/><Interior ss:Color="#FFFFFF" ss:Pattern="Solid"/>'.$borderThin.'</Style>'
            .'<Style ss:ID="CellLeftAlt"><Alignment ss:Horizontal="Left" ss:Vertical="Center" ss:WrapText="1"/><Font ss:FontName="Calibri" ss:Size="9.5" ss:Color="#1E293B"/><Interior ss:Color="#F8FAFC" ss:Pattern="Solid"/>'.$borderThin.'</Style>'
            .'<Style ss:ID="CellLeftBold"><Alignment ss:Horizontal="Left" ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="9.5" ss:Bold="1" ss:Color="#0F172A"/><Interior ss:Color="#FFFFFF" ss:Pattern="Solid"/>'.$borderThin.'</Style>'
            .'<Style ss:ID="CellLeftBoldAlt"><Alignment ss:Horizontal="Left" ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="9.5" ss:Bold="1" ss:Color="#0F172A"/><Interior ss:Color="#F8FAFC" ss:Pattern="Solid"/>'.$borderThin.'</Style>'
            .'<Style ss:ID="CellNum"><Alignment ss:Horizontal="Right" ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="9.5" ss:Bold="1" ss:Color="#0F172A"/><Interior ss:Color="#FFFFFF" ss:Pattern="Solid"/><NumberFormat ss:Format="#,##0"/>'.$borderThin.'</Style>'
            .'<Style ss:ID="CellNumAlt"><Alignment ss:Horizontal="Right" ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="9.5" ss:Bold="1" ss:Color="#0F172A"/><Interior ss:Color="#F8FAFC" ss:Pattern="Solid"/><NumberFormat ss:Format="#,##0"/>'.$borderThin.'</Style>'
            .'<Style ss:ID="CellOk"><Alignment ss:Horizontal="Right" ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="9.5" ss:Bold="1" ss:Color="#16A34A"/><Interior ss:Color="#FFFFFF" ss:Pattern="Solid"/><NumberFormat ss:Format="#,##0"/>'.$borderThin.'</Style>'
            .'<Style ss:ID="CellOkAlt"><Alignment ss:Horizontal="Right" ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="9.5" ss:Bold="1" ss:Color="#16A34A"/><Interior ss:Color="#F8FAFC" ss:Pattern="Solid"/><NumberFormat ss:Format="#,##0"/>'.$borderThin.'</Style>'
            .'<Style ss:ID="CellNg"><Alignment ss:Horizontal="Right" ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="9.5" ss:Bold="1" ss:Color="#DC2626"/><Interior ss:Color="#FFFFFF" ss:Pattern="Solid"/><NumberFormat ss:Format="#,##0"/>'.$borderThin.'</Style>'
            .'<Style ss:ID="CellNgAlt"><Alignment ss:Horizontal="Right" ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="9.5" ss:Bold="1" ss:Color="#DC2626"/><Interior ss:Color="#F8FAFC" ss:Pattern="Solid"/><NumberFormat ss:Format="#,##0"/>'.$borderThin.'</Style>'
            .'<Style ss:ID="CellWarn"><Alignment ss:Horizontal="Right" ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="9.5" ss:Bold="1" ss:Color="#D97706"/><Interior ss:Color="#FFFFFF" ss:Pattern="Solid"/><NumberFormat ss:Format="#,##0"/>'.$borderThin.'</Style>'
            .'<Style ss:ID="CellWarnAlt"><Alignment ss:Horizontal="Right" ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="9.5" ss:Bold="1" ss:Color="#D97706"/><Interior ss:Color="#F8FAFC" ss:Pattern="Solid"/><NumberFormat ss:Format="#,##0"/>'.$borderThin.'</Style>'
            .'<Style ss:ID="CellPct"><Alignment ss:Horizontal="Right" ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="9.5" ss:Color="#334155"/><Interior ss:Color="#FFFFFF" ss:Pattern="Solid"/>'.$borderThin.'</Style>'
            .'<Style ss:ID="CellPctAlt"><Alignment ss:Horizontal="Right" ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="9.5" ss:Color="#334155"/><Interior ss:Color="#F8FAFC" ss:Pattern="Solid"/>'.$borderThin.'</Style>'
            .'<Style ss:ID="BadgeOk"><Alignment ss:Horizontal="Center" ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="9" ss:Bold="1" ss:Color="#166534"/><Interior ss:Color="#DCFCE7" ss:Pattern="Solid"/>'.$borderThin.'</Style>'
            .'<Style ss:ID="BadgeNg"><Alignment ss:Horizontal="Center" ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="9" ss:Bold="1" ss:Color="#991B1B"/><Interior ss:Color="#FEE2E2" ss:Pattern="Solid"/>'.$borderThin.'</Style>'
            .'<Style ss:ID="BadgeWarn"><Alignment ss:Horizontal="Center" ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="9" ss:Bold="1" ss:Color="#92400E"/><Interior ss:Color="#FEF3C7" ss:Pattern="Solid"/>'.$borderThin.'</Style>'
            .'<Style ss:ID="BadgeBlue"><Alignment ss:Horizontal="Center" ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="9" ss:Bold="1" ss:Color="#005B94"/><Interior ss:Color="#E0F2FE" ss:Pattern="Solid"/>'.$borderThin.'</Style>'
            .'<Style ss:ID="TotalNavy"><Alignment ss:Horizontal="Right" ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="10" ss:Bold="1" ss:Color="#003B64"/><Interior ss:Color="#E0F2FE" ss:Pattern="Solid"/><NumberFormat ss:Format="#,##0"/>'.$borderThin.'</Style>'
            .'<Style ss:ID="TotalOk"><Alignment ss:Horizontal="Right" ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="10" ss:Bold="1" ss:Color="#166534"/><Interior ss:Color="#DCFCE7" ss:Pattern="Solid"/><NumberFormat ss:Format="#,##0"/>'.$borderThin.'</Style>'
            .'<Style ss:ID="TotalNg"><Alignment ss:Horizontal="Right" ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="10" ss:Bold="1" ss:Color="#991B1B"/><Interior ss:Color="#FEE2E2" ss:Pattern="Solid"/><NumberFormat ss:Format="#,##0"/>'.$borderThin.'</Style>'
            .'<Style ss:ID="TotalWarn"><Alignment ss:Horizontal="Right" ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="10" ss:Bold="1" ss:Color="#92400E"/><Interior ss:Color="#FEF3C7" ss:Pattern="Solid"/><NumberFormat ss:Format="#,##0"/>'.$borderThin.'</Style>'
            .'<Style ss:ID="TotalPct"><Alignment ss:Horizontal="Right" ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="10" ss:Bold="1" ss:Color="#003B64"/><Interior ss:Color="#E0F2FE" ss:Pattern="Solid"/>'.$borderThin.'</Style>';
    }
}
