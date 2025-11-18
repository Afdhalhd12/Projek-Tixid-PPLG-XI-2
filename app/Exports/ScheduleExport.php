<?php

namespace App\Exports;

use App\Models\Schedule;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ScheduleExport implements FromCollection, WithMapping, WithHeadings

{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Schedule::with(['cinema', 'movie'])->get();
    }
    private $no = 0;

    public function map($Schedule): array
    {

        $Schedule->price = 'Rp ' . number_format($Schedule->price, 0, ',', '.');
        return[
            ++$this->no,
            $Schedule->cinema['name'],
            $Schedule->movie['title'],
            array_merge($Schedule->hours),
            $Schedule->price

        ];


    }

    public function headings(): array{
        return [
            'No',
            'Bioskop',
            'Film',
            'Jam tayang',
            'Harga'
        ];

    }


}
