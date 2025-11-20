<?php

namespace App\Exports;

use App\Models\Movie;
//mengambil data dari model Movie
use Maatwebsite\Excel\Concerns\FromCollection;
//menggunakan package maatwebsite/excel untuk export data ke excel
use Maatwebsite\Excel\Concerns\WithHeadings;
//menggunakan trait WithHeadings untuk menambahkan header pada file excel
use Maatwebsite\Excel\Concerns\WithMapping;
//carbon untuk memanipulasi tanggal
use carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class MovieExport implements FromCollection, WithMapping, WithHeadings
{
    private $rowNumber = 0;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Movie::all();
    }

    public function headings(): array
    {
        return [
            'No',
            'Judul',
            'Durasi',
            'Genre',
            'Sutradara',
            'Usia Minimal',
            'Poster',
            'Sinopsis',
        ];
    }

    public function map($movie): array
    {
        return [
            //incremen rowNumber yang sebelumnya
            ++$this->rowNumber,
            $movie->title,
            //02:00 -> 2 Jam 0 Menit
            //fotmat 'H' untuk jam, 'i' untuk menit
            Carbon::parse($movie->duration)->format('h') . ' Jam ' . Carbon::parse($movie->duration)->format('i') . ' Menit',
            $movie->genre,
            $movie->director,
            $movie->age_rating . '+',
            //poster berupa url, maka hanya menampilkan nama file nya saja
            asset('storage/' . $movie->poster) . '/' . $movie->poster,
            $movie->description,
        ];
    }
}
