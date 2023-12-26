<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategori = [
            [
                'idKategori' => '1',
                'namaKategori' => 'Elektronik',
            ], [
                'idKategori' => '2',
                'namaKategori' => 'Mainan',
            ], [
                'idKategori' => '3',
                'namaKategori' => 'Kosmetik',
            ], [
                'idKategori' => '4',
                'namaKategori' => 'Fashion',
            ], [
                'idKategori' => '5',
                'namaKategori' => 'Olahraga',
            ], [
                'idKategori' => '6',
                'namaKategori' => 'Furnitur',
            ], [
                'idKategori' => '7',
                'namaKategori' => 'Peralatan Rumah Tangga',
            ], 
            ];

            foreach ($kategori as $key => $value){
                Kategori::create($value);
            }
    }
}
