<?php

namespace App\Exports;

use App\Models\Suggestion;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize; // Biar kolom otomatis lebar
use Maatwebsite\Excel\Concerns\WithStyles; // Biar bisa kasih warna/bold
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SuggestionsExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $from_date;
    protected $to_date;

    public function __construct($from_date, $to_date)
    {
        $this->from_date = $from_date;
        $this->to_date = $to_date;
    }

    public function query()
    {
        // Ambil data berdasarkan range tanggal dan urutkan dari yang terbaru
        return Suggestion::query()
            ->with('user')
            ->whereBetween('created_at', [$this->from_date . ' 00:00:00', $this->to_date . ' 23:59:59'])
            ->latest();
    }

    // Mengatur Header (Baris Pertama)
    public function headings(): array
    {
        return [
            'NO',
            'TANGGAL & WAKTU',
            'NAMA KARYAWAN',
            'NIK',
            'SUBJEK SARAN',
            'PESAN / ASPIRASI',
            'STATUS',
            'METODE'
        ];
    }

    // Mengatur isi kolom (Mapping)
    private $rowNumber = 0;
    public function map($saran): array
    {
        $this->rowNumber++;
        return [
            $this->rowNumber,
            $saran->created_at->format('d M Y - H:i') . ' WIB',
            $saran->is_anonymous ? 'ANONIM' : strtoupper($saran->user->name),
            $saran->is_anonymous ? '-' : $saran->user->nik,
            strtoupper($saran->subject),
            $saran->message,
            $this->getStatusLabel($saran->status),
            $saran->is_anonymous ? 'RAHASIA' : 'TERBUKA'
        ];
    }

    // Logic untuk label status
    private function getStatusLabel($status)
    {
        if ($status == 0) return 'BARU';
        if ($status == 1) return 'SUDAH DIBACA';
        if ($status == 2) return 'DIARSIPKAN';
        return 'UNKNOWN';
    }

    // Memberi gaya (Style) pada excel
    public function styles(Worksheet $sheet)
    {
        return [
            // Baris 1 (Heading) jadi Bold dan background abu-abu terang
            1 => [
                'font' => ['bold' => true],
                'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
            ],
        ];
    }
}