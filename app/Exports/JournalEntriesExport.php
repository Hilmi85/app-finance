<?php

namespace App\Exports;

use App\Models\JournalEntry;
use Maatwebsite\Excel\Concerns\{
    FromCollection, WithHeadings, WithMapping, WithStyles, WithEvents
};
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Events\AfterSheet;

class JournalEntriesExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithEvents
{
    protected $entries;

    public function __construct()
    {
        $this->entries = JournalEntry::latest()->get();
    }

    public function collection()
    {
        return $this->entries;
    }

    public function headings(): array
    {
        return ['ID', 'Journal ID', 'Account ID', 'Description', 'Debit', 'Credit', 'Created At'];
    }

    public function map($entry): array
    {
        return [
            $entry->id,
            $entry->journal_id,
            $entry->account_id,
            $entry->description,
            $entry->debit,
            $entry->credit,
            $entry->created_at?->format('d M Y'),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $event->sheet->getStyle('A1:G1')->applyFromArray([
                    'fill' => [
                        'fillType' => 'solid',
                        'startColor' => ['rgb' => 'E2E8F0'],
                    ],
                    'borders' => [
                        'allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],
                    ],
                ]);
            },
        ];
    }
}

