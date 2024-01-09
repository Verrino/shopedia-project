<?php

namespace Database\Seeders;

use App\Models\Kurir;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KurirSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kurir = [
            [
                'idKurir' => '1',
                'namaKurir' => 'JNE',
            ],
            [
                'idKurir' => '2',
                'namaKurir' => 'JNT',
            ],
            [
                'idKurir' => '3',
                'namaKurir' => 'SiCepat',
            ],
            [
                'idKurir' => '4',
                'namaKurir' => 'Pos Indonesia',
            ],
            [
                'idKurir' => '5',
                'namaKurir' => 'TIKI',
            ]
        ];

        foreach ($kurir as $key => $value){
            Kurir::create($value);
        }
    }
}
