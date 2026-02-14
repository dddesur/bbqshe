<?php

namespace App\Exports;

use App\Models\Report;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ReportsExport implements FromCollection, WithHeadings, WithMapping, WithColumnWidths, WithStyles, WithEvents
{
    protected $filters;

    public function __construct($filters)
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = Report::with('user');

        if (!empty($this->filters['start_date']) && !empty($this->filters['end_date'])) {
            $query->whereBetween('created_at', [$this->filters['start_date'] . ' 00:00:00', $this->filters['end_date'] . ' 23:59:59']);
        }

        if (!empty($this->filters['category'])) {
            $query->where('category', $this->filters['category']);
        }

        if (!empty($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }

        return $query->latest()->get();
    }

    /**
     * Header Tabel - Sekarang ada kolom Kategori Utama dan Jenis Laporan
     */
    public function headings(): array
    {
        return [
            'TANGGAL LAPORAN',
            'KATEGORI UTAMA',       // QUALITY / SAFETY / ENVIRONMENT
            'JENIS LAPORAN',        // Kualitas Produk / Kondisi Tidak Aman / dll
            'NAMA ASLI PELAPOR',    
            'KODE ANONIM',          
            'LOKASI TEMUAN',        
            'JUDUL TEMUAN',         
            'DESKRIPSI LENGKAP'     
        ];
    }

    /**
     * Mapping Data - Sesuaikan 'type' dengan nama kolom sub-kategori lo
     */
    public function map($report): array
    {
        return [
            $report->created_at->format('d/m/Y H:i') . ' WIB',
            strtoupper($report->category),
            strtoupper($report->type ?? $report->sub_category ?? '-'), // Cek nama kolom lo di database (type atau sub_category)
            strtoupper($report->user->name ?? 'N/A'), 
            $report->user->anonymous_code ?? 'N/A',
            strtoupper($report->location),
            strtoupper($report->title),
            $report->description,
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 20, 'B' => 20, 'C' => 25, 'D' => 30, 
            'E' => 20, 'F' => 25, 'G' => 30, 'H' => 60
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '1D4ED8'] 
                ],
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                // Sekarang Deskripsi di kolom H
                $event->sheet->getStyle('H')->getAlignment()->setWrapText(true);
                $lastRow = $event->sheet->getHighestRow();
                $event->sheet->getStyle('A1:H' . $lastRow)
                    ->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP);
                $event->sheet->getStyle('A1:H' . $lastRow)
                    ->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
            },
        ];
    }
}