<?php

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Writer\Html;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class Export extends Controller {
    
    private function buildSpreadsheet($id) {
        $firebase = new Firebase();
        $p = $firebase->get('pekerjaan/' . $id);
        
        if(!$p) return null;

        $transaksi = isset($p['transaksi']) ? (array)$p['transaksi'] : [];
        $nilai_kontrak = (int)$p['modal_awal'];
        $dpp = isset($p['dpp']) ? (int)$p['dpp'] : round($nilai_kontrak * 100 / 111);
        $ppn = isset($p['ppn']) ? (int)$p['ppn'] : $nilai_kontrak - $dpp;
        $pph = round($dpp * 0.0175); 
        $uang_masuk = $nilai_kontrak - $ppn - $pph;
        $total_pengeluaran = $p['total_pengeluaran'] ?? 0;
        $profit = $dpp - $total_pengeluaran;

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // --- KONFIGURASI LEBAR KOLOM ---
        $sheet->getColumnDimension('A')->setWidth(5);   // Untuk Nomor (NO)
        $sheet->getColumnDimension('B')->setWidth(15);  // Bagian dari Label
        $sheet->getColumnDimension('C')->setWidth(3);   // Khusus Titik Dua (:)
        $sheet->getColumnDimension('D')->setWidth(25);  // Nominal / Sebagian Uraian
        $sheet->getColumnDimension('E')->setWidth(15);  // Keterangan

        // Judul (Tetap di Baris 1)
        $sheet->setCellValue('A1', 'MONITORING PROYEK');
        $sheet->mergeCells('A1:E1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Info Proyek (Mulai dari Baris 4, memberi jarak 2 baris dari judul)
        $infoRows = [
            ['row' => 4, 'label' => 'NO/PROYEK/LOKASI', 'val' => $p['nama_pekerjaan']],
            ['row' => 5, 'label' => 'NO. KONTRAK', 'val' => $p['kode_pekerjaan']],
            ['row' => 6, 'label' => 'NILAI KONTRAK', 'val' => $nilai_kontrak]
        ];

        foreach($infoRows as $info) {
            $r = $info['row'];
            $sheet->mergeCells("A$r:B$r");
            $sheet->setCellValue("A$r", $info['label']);
            $sheet->setCellValue("C$r", ":");
            $sheet->setCellValue("D$r", $info['val']);
            
            $sheet->getStyle("A$r")->getFont()->setBold(true);
            $sheet->getStyle("C$r")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }
        
        // Format Nilai Kontrak
        $sheet->getStyle('D6')->getNumberFormat()->setFormatCode('#,##0');
        $sheet->getStyle('D6')->getFont()->setBold(true);
        $sheet->getStyle('D6')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

        // Header Tabel (Baris 8)
        $sheet->setCellValue('A8', 'NO');
        $sheet->setCellValue('B8', 'URAIAN PEKERJAAN');
        $sheet->mergeCells('B8:C8'); 
        $sheet->setCellValue('D8', 'JUMLAH');
        $sheet->setCellValue('E8', 'KET');
        
        $headerStyle = [
            'font' => ['bold' => true],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E0E0E0']]
        ];
        $sheet->getStyle('A8:E8')->applyFromArray($headerStyle);

        // Data Transaksi (Mulai dari Baris 9)
        $row = 9;
        $no = 1;
        if(!empty($transaksi)) {
            foreach($transaksi as $t) {
                $sheet->setCellValue('A' . $row, $no++);
                $sheet->setCellValue('B' . $row, $t['keterangan'] ?? '-');
                $sheet->mergeCells('B' . $row . ':C' . $row);
                $sheet->setCellValue('D' . $row, $t['nominal'] ?? 0);
                $sheet->setCellValue('E' . $row, '');
                
                $sheet->getStyle('D' . $row)->getNumberFormat()->setFormatCode('#,##0');
                $sheet->getStyle('A' . $row . ':E' . $row)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
                $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('D' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $row++;
                
                // Spasi Baris Kosong (opsional, jika ingin ada garis di bawahnya)
                $sheet->mergeCells('B' . $row . ':C' . $row);
                $sheet->getStyle('A' . $row . ':E' . $row)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
                $row++;
            }
        }

        // Footer JUMLAH TOTAL
        $sheet->setCellValue('B' . $row, 'JUMLAH');
        $sheet->mergeCells('B' . $row . ':C' . $row);
        $sheet->setCellValue('D' . $row, $total_pengeluaran);
        $sheet->setCellValue('E' . $row, '');
        $sheet->getStyle('B' . $row . ':E' . $row)->getFont()->setBold(true);
        $sheet->getStyle('B' . $row . ':E' . $row)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        
        // Mengatur Label "JUMLAH" agar Rata Tengah
        $sheet->getStyle('B' . $row . ':C' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        
        // Mengatur Angka Total agar kembali Rata Kanan
        $sheet->getStyle('D' . $row)->getNumberFormat()->setFormatCode('#,##0');
        $sheet->getStyle('D' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $row += 2;

        // Pajak & Profit (Geser ke kolom D agar sejajar nominal)
        $taxRows = [
            ['label' => 'DPP :', 'val' => $dpp, 'style' => null],
            ['label' => 'PPN :', 'val' => $ppn, 'style' => null],
            ['label' => 'PPH :', 'val' => $pph, 'style' => null],
            ['label' => 'UANG MASUK:', 'val' => $uang_masuk, 'style' => null],
            ['label' => 'PROFIT PEKERJAAN :', 'val' => $profit, 'style' => 'yellow']
        ];

        foreach($taxRows as $tax) {
            $sheet->setCellValue('D' . $row, $tax['label']);
            $sheet->setCellValue('E' . $row, $tax['val']);
            $sheet->getStyle('E' . $row)->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle('E' . $row)->getFont()->setBold(true);
            
            // Mengatur Label (Kolom D) agar Rata Kanan
            $sheet->getStyle('D' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            
            if($tax['style'] == 'yellow') {
                $sheet->getStyle("D$row:E$row")->getFont()->setBold(true);
                $sheet->getStyle("D$row:E$row")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('FFFF00');
            }
            $row++;
        }
        
        $row += 2;

        // --- TANDA TANGAN ---
        $date_str = 'Denpasar, ' . date('d F Y');
        $sheet->setCellValue('D' . $row, $date_str);
        $sheet->mergeCells('D' . $row . ':E' . $row);
        $sheet->getStyle('D' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        
        $row++;
        $sheet->setCellValue('A' . $row, 'Mengetahui');
        $sheet->mergeCells('A' . $row . ':B' . $row);
        $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        
        $sheet->setCellValue('D' . $row, 'Dibuat Oleh');
        $sheet->mergeCells('D' . $row . ':E' . $row);
        $sheet->getStyle('D' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        
        $row += 4;
        $sheet->setCellValue('A' . $row, 'Made Alit Neker');
        $sheet->mergeCells('A' . $row . ':B' . $row);
        $sheet->getStyle('A' . $row)->getFont()->setBold(true)->setUnderline(true);
        $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        
        $sheet->setCellValue('D' . $row, 'I Kadek Rahendra');
        $sheet->mergeCells('D' . $row . ':E' . $row);
        $sheet->getStyle('D' . $row)->getFont()->setBold(true)->setUnderline(true);
        $sheet->getStyle('D' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // --- HAPUS GRIDLINES ---
        $sheet->setShowGridlines(false);

        return [$spreadsheet, $p['kode_pekerjaan']];
    }

    public function excel($id) {
        $id = urldecode($id);
        $result = $this->buildSpreadsheet($id);
        if(!$result) exit;
        list($spreadsheet, $kode) = $result;
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="Monitoring_' . $kode . '.xlsx"');
        header('Cache-Control: max-age=0');
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function preview($id) {
        $id = urldecode($id);
        $result = $this->buildSpreadsheet($id);
        if(!$result) exit;
        list($spreadsheet, $kode) = $result;
        $writer = new Html($spreadsheet);
        echo "<html><head><title>Preview Excel - $kode</title><link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'><style>body { background: #f4f4f4; padding: 20px; }.spreadsheet-container { background: white; padding: 40px; box-shadow: 0 0 10px rgba(0,0,0,0.1); display: inline-block; min-width: 800px; }table { border-collapse: collapse; width: 100%; }</style></head><body><div class='container text-center mb-4'><h2>Preview Laporan Excel</h2><a href='javascript:window.close()' class='btn btn-secondary me-2'>Tutup Preview</a><a href='" . BASEURL . "/index.php?url=export/excel/" . urlencode($id) . "' class='btn btn-success'>Unduh Excel Sekarang</a></div><div class='text-center'><div class='spreadsheet-container'>";
        $writer->save('php://output');
        echo "</div></div></body></html>";
        exit;
    }
}
