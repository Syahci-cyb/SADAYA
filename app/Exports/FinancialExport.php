<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class FinancialExport implements FromCollection, WithHeadings, WithMapping, WithTitle
{
    protected $data;
    protected $title;

    public function __construct($data, $title = 'Laporan')
    {
        $this->data = $data;
        $this->title = $title;
    }

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Keterangan',
            'Tipe',
            'Nominal',
        ];
    }

    public function map($row): array
    {
        return [
            $row['date'],
            $row['description'],
            $row['type'],
            $row['amount'],
        ];
    }

    public function title(): string
    {
        return $this->title;
    }
}
