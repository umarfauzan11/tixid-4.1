<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Support\Facades\Storage;

class UserExport implements FromCollection, WithMapping, WithHeadings
{
    private $rowNumber = 0;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return User::all();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama',
            'Email',
            'Role',
        ];
    }

    public function map($user): array
    {
        return [
            //incremen rowNumber yang sebelumnya
            ++$this->rowNumber,
            $user->name,
            $user->email,
            $user->role,
        ];
    }
}
