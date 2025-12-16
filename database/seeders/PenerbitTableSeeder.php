<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PenerbitTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('penerbit')->insert([
            [
                'penerbit' => 'Graha Ilmu',
                'alamat' => 'Ruko Jambusari',
                'telp' => '0274-882262',
                'e_mail' => 'pesanan@graha.co.id'
            ],
            [
                'penerbit' => 'Jaya Press',
                'alamat' => 'Jl. Wonosari',
                'telp' => '021-2113',
                'e_mail' => 'wijaya@gmail.com'
            ],
            [
                'penerbit' => 'MediaKOM',
                'alamat' => 'Deresan, Yogyakarta',
                'telp' => '0274-21212',
                'e_mail' => 'penerbitmedia@gmail.com'
            ],
        ]);
    }
}
