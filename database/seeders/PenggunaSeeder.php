<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pengguna;
use Illuminate\Support\Facades\Hash;

class PenggunaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pengguna = [
            [
                'idPengguna' => '1',
                'namaPengguna' => 'Toko Apa Saja',
                'emailPengguna' => 'tokoapasaja@gmail.com',
                'password' => Hash::make('123456'),
                'alamatPengguna' => 'Jalan Bunga 123',
                'jenisKelamin' => 'L',
                'rolePengguna' => 'penjual',
                'noTelepon' => '082145127512',
                'noRekening' => '80143642'
            ],[
                'idPengguna' => '2',
                'namaPengguna' => 'Agus',
                'emailPengguna' => 'Agustian@gmail.com',
                'password' => Hash::make('1234567'),
                'alamatPengguna' => 'Jalan Singa 123',
                'jenisKelamin' => 'L',
                'rolePengguna' => 'pembeli',
                'noTelepon' => '082397421522'
            ],
        ];

        foreach ($pengguna as $key => $value){
            Pengguna::create($value);
        }
    }
}

