<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BukuTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('buku')->insert([
            [
                'judul' => 'Pemrograman Web dengan Laravel',
                'pengarang' => 'Rizal Arifin',
                'penerbit' => 'Andi Offset',
                'tahun_terbit' => 2021,
                'isbn' => '978-602-1234-11-1'
            ],
            [
                'judul' => 'Belajar PHP untuk Pemula',
                'pengarang' => 'Dwi Cahyo',
                'penerbit' => 'Graha Ilmu',
                'tahun_terbit' => 2020,
                'isbn' => '978-602-9876-22-2'
            ],
            [
                'judul' => 'Algoritma dan Struktur Data',
                'pengarang' => 'Putri Santosa',
                'penerbit' => 'Deepublish',
                'tahun_terbit' => 2022,
                'isbn' => '978-602-3456-33-3'
            ],
        ]);
    }
}
