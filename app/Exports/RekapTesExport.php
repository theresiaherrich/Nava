<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class RekapTesExport implements FromArray, WithHeadings, ShouldAutoSize
{
    public function __construct(protected array $rows) {}

    public function headings(): array
    {
        return [
            'No',
            'Nama Siswa',
            'NIS',
            'Kelas',
            'Jenjang',
            'Tanggal Tes',
            'Kode RIASEC',
            'Status',
        ];
    }

    public function array(): array
    {
        return $this->rows;
    }
}
