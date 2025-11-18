<?php

namespace App\Exports;

use App\Models\Cinema;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CinemaExport implements FromCollection, WithMapping, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Cinema::all();
    }
    private $no = 0;
    public function map($Cinema): array
    {
        return [
            ++$this->no,
            $Cinema->name,
            $Cinema->location,

        ];
    }
    public function headings(): array{
        return [
            'No',
            'Name',
            'Location',
        ];
    }

}
