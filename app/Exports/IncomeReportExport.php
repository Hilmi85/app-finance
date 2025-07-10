<?php

namespace App\Exports;

use App\Models\Payable;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\{
    FromCollection, WithHeadings, WithStyles, WithColumnWidths, WithEvents, ShouldAutoSize
};
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Events\AfterSheet;

class IncomeReportExport implements FromCollection, WithHeadings, WithStyles, WithEvents, ShouldAutoSize
{
    protected $data;
    protected $totalAmount;

    public function __construct()
    {
        $start = Carbon::now()->subMonths(5)->startOfMonth();
        $end   = Carbon::now()->endOfMonth();

        $this->data = Payable::with('partner')
            ->where('status', 'paid')
            ->whereBetween('paid_at', [$start, $end])
            ->orderBy('paid_at', 'desc')
            ->get();

        $this->totalAmount = $this->data->sum('amount');
    }

    public function collection()
    {
        $rows = $this->data->map(function ($payable) {
            return [
                $payable->paid_at->format('d M Y'),
                $payable->partner->name ?? '-',
                $payable->amount,
                $payable->description ?? '-',
            ];
        });

        // Append total row
        $rows->push([
            '', 'TOTAL', $this->totalAmount, ''
        ]);

        return $rows;
    }

    public function headings(): array
    {
        return ['Tanggal', 'Klien', 'Jumlah', 'Keterangan'];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]], // Header bold
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $rowCount = count($this->data) + 2; // +1 for header, +1 for total row

                // Style header
                $event->sheet->getStyle('A1:D1')->applyFromArray([
                    'font' => ['bold' => true],
                    'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'EFF6FF'],
                    ],
                    'borders' => [
                        'allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],
                    ],
                ]);

                // Style entire data including total
                $event->sheet->getStyle("A2:D{$rowCount}")->applyFromArray([
                    'borders' => [
                        'allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],
                    ],
                    'alignment' => [
                        'vertical' => 'center',
                        'horizontal' => 'left',
                    ],
                ]);

                // Style Total row
                $event->sheet->getStyle("B{$rowCount}:C{$rowCount}")->applyFromArray([
                    'font' => ['bold' => true],
                    'fill' => [
                        'fillType' => 'solid',
                        'startColor' => ['rgb' => 'FEE2E2'],
                    ],
                ]);

                // Format column C as currency
                $event->sheet->getStyle("C2:C{$rowCount}")
                    ->getNumberFormat()
                    ->setFormatCode('#,##0');
            },
        ];
    }
}
