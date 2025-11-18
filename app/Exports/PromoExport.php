<?php

namespace App\Exports;

use App\Models\Promo;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PromoExport implements FromCollection, WithMapping, WithHeadings

{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Promo::all();
    }
    private $no = 0;

    public function map($Promo): array
    {
        if($Promo->type == 'percent') {
            $Promo->discount = $Promo->discount . '%';
        } else {
            $Promo->discount = 'Rp ' . number_format($Promo->discount, 0, ',', '.');
        }
        return [
            ++$this->no,
            $Promo->promo_code,
            $Promo->discount,

        ];
    }

    public function headings(): array{
        return [
            'no',
            'Promo Code',
            'Discount',
        ];
    }


}
