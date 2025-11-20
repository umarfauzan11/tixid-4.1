<?php

namespace App\Exports;

use App\Models\Promo;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Support\Facades\Storage;

class PromoExport implements FromCollection, WithMapping, WithHeadings
{
    private $rowNumber = 0;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Promo::all();
    }

    public function headings(): array
    {
        return [
            'No',
            'Kode Promo',
            'Tipe Promo',
        ];
    }

    //public function map($promo) untuk memetakan data promo ke dalam format yang diinginkan
    public function map($promo): array
    {
        return [
            //incremen rowNumber yang sebelumnya
            ++$this->rowNumber,
            $promo->promo_code,
            $promo->type == 'percent' ? $promo->discount . '%' : 'Rp ' . number_format($promo->discount, 0, ',', '.'),
        ];
    }
}
