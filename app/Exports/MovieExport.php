<?php

namespace App\Exports;

use App\Models\Movie;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class MovieExport implements FromCollection, WithMapping, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Movie::all();
    }
    private $no = 0;
    public function map($Movie): array
    {
        return [
            ++$this->no,
            $Movie->title,
            $Movie->genre,
            $Movie->director,
            // Carbon : manipulasi datetime laravel. h (jam) i (menit)
            Carbon::parse($Movie->duration)->format('h').' Jam' . Carbon::parse($Movie->duration)->format('i').' Menit',
            $Movie->age_rating . "+",
            asset('storage/'.$Movie->poster),
            $Movie->description

        ];
    }
    public function headings(): array{
        return [
            'No',
            'Title',
            'Genre',
            'Director',
            'Duration',
            'Rating',
            'Poster',
            'Sinopsis'

        ];
    }
}
