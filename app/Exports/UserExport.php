<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;
class UserExport implements FromCollection, WithMapping, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return User::whereIn('role', ['admin', 'staff'])->get();
    }
    private $no = 0;
    public function map($User): array
    {
        return [
            ++$this->no,
            $User->name,
            $User->email,
            $User->role,
           Carbon::parse($User->created_at)->format('d-m-Y')
        ];
    }
    public function headings(): array{
        return [
            'No',
            'Nama',
            'Email',
            'Role',
            'Tanggal Bergabung'
        ];
    }
}
