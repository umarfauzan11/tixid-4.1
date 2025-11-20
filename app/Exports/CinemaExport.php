<?php

namespace App\Exports;

use App\Models\Cinema;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
// use carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class CinemaExport implements FromCollection, WithHeadings, WithMapping
{
    private $rowNumber = 0;
    // untuk menampilkan nomor urut
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Cinema::all();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Cinema',
            'Lokasi',
        ];
    }

    public function map($cinema): array
    {
        return [
            //incremen rowNumber yang sebelumnya
            ++$this->rowNumber,
            $cinema->name, //untuk menampilkan nama cinema
            $cinema->location,
        ];
    }
}
