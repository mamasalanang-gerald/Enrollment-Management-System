<?php
// src/exporter.php - Export functions for CSV, Excel, and PDF with improved layouts

/**
 * Export data as CSV
 */
function export_csv(string $filename, array $headers, array $rows) {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . basename($filename) . '"');
    header('Cache-Control: max-age=0');
    
    $out = fopen('php://output', 'w');
    
    // Add BOM for Excel UTF-8 compatibility
    fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
    
    // Write headers
    if ($headers) {
        fputcsv($out, $headers);
    }
    
    // Write data rows
    foreach ($rows as $r) {
        fputcsv($out, $r);
    }
    
    fclose($out);
    exit;
}

/**
 * Export data as Excel-compatible CSV
 */
function export_excel_csv(string $filename, array $headers, array $rows) {
    header('Content-Type: application/vnd.ms-excel; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . basename($filename) . '"');
    header('Cache-Control: max-age=0');
    
    $out = fopen('php://output', 'w');
    
    // Add BOM for UTF-8
    echo "\xEF\xBB\xBF";
    
    if ($headers) {
        fputcsv($out, $headers, "\t"); // Tab-separated for better Excel compatibility
    }
    
    foreach ($rows as $r) {
        fputcsv($out, $r, "\t");
    }
    
    fclose($out);
    exit;
}

/**
 * Export data as PDF with auto-sizing columns and word wrap
 */
function export_pdf(string $filename, string $title, array $headers, array $rows) {
    require_once __DIR__ . '/lib/fpdf.php';
    
    // Create custom PDF class with multi-cell table support
    $pdf = new class('L', 'mm', 'A4') extends FPDF {
        protected $widths;
        protected $aligns;
        
        function SetWidths($w) {
            $this->widths = $w;
        }
        
        function SetAligns($a) {
            $this->aligns = $a;
        }
        
        function Row($data, $isHeader = false) {
            // Calculate the height of the row
            $nb = 0;
            for ($i = 0; $i < count($data); $i++) {
                $nb = max($nb, $this->NbLines($this->widths[$i], $data[$i]));
            }
            $h = 6 * $nb;
            
            // Check if we need a page break
            $this->CheckPageBreak($h);
            
            // Draw the cells
            for ($i = 0; $i < count($data); $i++) {
                $w = $this->widths[$i];
                $a = isset($this->aligns[$i]) ? $this->aligns[$i] : 'L';
                
                // Save position
                $x = $this->GetX();
                $y = $this->GetY();
                
                // Draw border
                $this->Rect($x, $y, $w, $h);
                
                // Print text with word wrap
                if ($isHeader) {
                    $this->SetFont('Arial', 'B', 9);
                    $this->SetFillColor(52, 73, 94); // Dark header
                    $this->SetTextColor(255, 255, 255);
                    $this->Rect($x, $y, $w, $h, 'F');
                } else {
                    $this->SetFont('Arial', '', 8);
                    $this->SetTextColor(0, 0, 0);
                }
                
                $this->MultiCell($w, 6, $data[$i], 0, $a);
                
                // Move to next cell position
                $this->SetXY($x + $w, $y);
            }
            
            // Move to next row
            $this->Ln($h);
            
            // Reset colors
            $this->SetTextColor(0, 0, 0);
        }
        
        function CheckPageBreak($h) {
            if ($this->GetY() + $h > $this->PageBreakTrigger) {
                $this->AddPage($this->CurOrientation);
            }
        }
        
        function NbLines($w, $txt) {
            $cw = &$this->CurrentFont['cw'];
            if ($w == 0) $w = $this->w - $this->rMargin - $this->x;
            $wmax = ($w - 2 * $this->cMargin) * 1000 / $this->FontSize;
            $s = str_replace("\r", '', $txt);
            $nb = strlen($s);
            if ($nb > 0 && $s[$nb-1] == "\n") $nb--;
            $sep = -1;
            $i = 0;
            $j = 0;
            $l = 0;
            $nl = 1;
            while ($i < $nb) {
                $c = $s[$i];
                if ($c == "\n") {
                    $i++;
                    $sep = -1;
                    $j = $i;
                    $l = 0;
                    $nl++;
                    continue;
                }
                if ($c == ' ') $sep = $i;
                $l += isset($cw[$c]) ? $cw[$c] : 500;
                if ($l > $wmax) {
                    if ($sep == -1) {
                        if ($i == $j) $i++;
                    } else {
                        $i = $sep + 1;
                    }
                    $sep = -1;
                    $j = $i;
                    $l = 0;
                    $nl++;
                } else {
                    $i++;
                }
            }
            return $nl;
        }
    };
    
    $pdf->AddPage();
    $pdf->SetTitle($title);
    $pdf->SetAuthor('Enrollment Management System');
    $pdf->SetAutoPageBreak(true, 15);
    
    // Title
    $pdf->SetFont('Arial', 'B', 16);
    $pdf->SetTextColor(52, 73, 94);
    $pdf->Cell(0, 10, $title, 0, 1, 'C');
    
    // Subtitle with date
    $pdf->SetFont('Arial', '', 10);
    $pdf->SetTextColor(128, 128, 128);
    $pdf->Cell(0, 6, 'Generated: ' . date('F j, Y \a\t g:i A'), 0, 1, 'C');
    $pdf->Ln(5);
    
    // Calculate column widths based on content
    $pageWidth = $pdf->GetPageWidth() - 20; // margins
    $colCount = count($headers);
    $widths = calculateColumnWidths($headers, $rows, $pageWidth, $colCount);
    
    $pdf->SetWidths($widths);
    
    // Clean headers for PDF
    $cleanHeaders = array_map(function($h) {
        return cleanForPdf(ucwords(str_replace('_', ' ', $h)));
    }, $headers);
    
    // Print header row
    $pdf->Row($cleanHeaders, true);
    
    // Print data rows with alternating colors
    $pdf->SetFillColor(245, 245, 245);
    $rowNum = 0;
    foreach ($rows as $row) {
        $cleanRow = array_map('cleanForPdf', $row);
        $pdf->Row($cleanRow, false);
        $rowNum++;
    }
    
    // Footer info
    $pdf->Ln(5);
    $pdf->SetFont('Arial', 'I', 8);
    $pdf->SetTextColor(128, 128, 128);
    $pdf->Cell(0, 5, 'Total Records: ' . count($rows), 0, 1, 'L');
    
    $pdf->Output('D', $filename);
    exit;
}

/**
 * Calculate optimal column widths based on content
 */
function calculateColumnWidths($headers, $rows, $pageWidth, $colCount) {
    // Define minimum and maximum widths
    $minWidth = 15;
    $maxWidth = 80;
    
    // Calculate content-based widths
    $contentWidths = [];
    
    for ($i = 0; $i < $colCount; $i++) {
        $maxLen = strlen($headers[$i]);
        
        // Check data rows for max length
        foreach ($rows as $row) {
            if (isset($row[$i])) {
                $len = strlen((string)$row[$i]);
                if ($len > $maxLen) $maxLen = $len;
            }
        }
        
        // Convert character count to approximate mm width (rough estimate)
        $contentWidths[$i] = min($maxWidth, max($minWidth, $maxLen * 2));
    }
    
    // Calculate total and scale to fit page
    $totalWidth = array_sum($contentWidths);
    $scale = $pageWidth / $totalWidth;
    
    $widths = [];
    for ($i = 0; $i < $colCount; $i++) {
        $widths[$i] = max($minWidth, $contentWidths[$i] * $scale);
    }
    
    return $widths;
}

/**
 * Clean text for PDF output (handle encoding)
 */
function cleanForPdf($text) {
    if ($text === null) return '';
    $text = strip_tags((string)$text);
    // Convert UTF-8 to Windows-1252 for FPDF compatibility
    $text = @iconv('UTF-8', 'windows-1252//TRANSLIT//IGNORE', $text);
    if ($text === false) {
        $text = preg_replace('/[^\x00-\x7F]/', '', $text);
    }
    return $text;
}

/**
 * Export as HTML table (alternative for complex layouts)
 */
function export_html_table(string $filename, string $title, array $headers, array $rows) {
    header('Content-Type: text/html; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . basename($filename) . '"');
    
    echo '<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>' . htmlspecialchars($title) . '</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { color: #2c3e50; text-align: center; }
        .meta { text-align: center; color: #7f8c8d; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #34495e; color: white; padding: 12px 8px; text-align: left; font-size: 12px; }
        td { padding: 10px 8px; border-bottom: 1px solid #ecf0f1; font-size: 11px; }
        tr:nth-child(even) { background: #f9f9f9; }
        tr:hover { background: #ecf0f1; }
        .footer { margin-top: 20px; font-size: 11px; color: #7f8c8d; }
    </style>
</head>
<body>
    <h1>' . htmlspecialchars($title) . '</h1>
    <div class="meta">Generated: ' . date('F j, Y \a\t g:i A') . '</div>
    <table>
        <thead>
            <tr>';
    
    foreach ($headers as $h) {
        echo '<th>' . htmlspecialchars(ucwords(str_replace('_', ' ', $h))) . '</th>';
    }
    
    echo '</tr>
        </thead>
        <tbody>';
    
    foreach ($rows as $row) {
        echo '<tr>';
        foreach ($row as $cell) {
            echo '<td>' . htmlspecialchars($cell ?? '') . '</td>';
        }
        echo '</tr>';
    }
    
    echo '</tbody>
    </table>
    <div class="footer">Total Records: ' . count($rows) . '</div>
</body>
</html>';
    exit;
}

