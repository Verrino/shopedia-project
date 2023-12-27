<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Produk;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $produk = [
            [
                'idProduk' => '1',
                'idPengguna' => '1',
                'namaProduk' => 'HP Xiaomi Redmi 10 5G 4/128',
                'idKategori' => '1',
                'hargaProduk' => 20508000,
                'stock' => 10,
                'detailProduk' => 'Handphone dengan spek yang bagus',
                'imageAsset' => 'Handphone.jpg'
            ],
            [
                'idProduk' => '2',
                'idPengguna' => '1',
                'namaProduk' => 'Boneka Banteng Lucu',
                'idKategori' => '2',
                'hargaProduk' => 150000,
                'stock' => 20,
                'detailProduk' => 'Boneka banteng lucu yang siap bermain dengan anak anda',
                'imageAsset' => 'Boneka.jpg'
            ],
            [
                'idProduk' => '3',
                'idPengguna' => '1',
                'namaProduk' => 'Set Make Up',
                'idKategori' => '3',
                'hargaProduk' => 299000,
                'stock' => 15,
                'detailProduk' => 'Make Up set yang lengkap dan dapat mempercantik wajah',
                'imageAsset' => 'MakeUp.jpeg'
            ],
            [
                'idProduk' => '4',
                'idPengguna' => '1',
                'namaProduk' => 'T-Shirt Warna Hitam',
                'idKategori' => '4',
                'hargaProduk' => 199000,
                'stock' => 50,
                'detailProduk' => 'T-Shirt dengan warna hitam',
                'imageAsset' => 'TShirt.jpg'
            ],[
                'idProduk' => '5',
                'idPengguna' => '1',
                'namaProduk' => 'Raket Badminton',
                'idKategori' => '5',
                'hargaProduk' => 399000,
                'stock' => 30,
                'detailProduk' => 'Raket super kuat yang tahan banting',
                'imageAsset' => 'Raket.jpg'
            ],[
                'idProduk' => '6',
                'idPengguna' => '1',
                'namaProduk' => 'Satu Set Meja Makan',
                'idKategori' => '6',
                'hargaProduk' => 4000000,
                'stock' => 5,
                'detailProduk' => 'Meja makan terjangkau dengan bahan kayu jati',
                'imageAsset' => 'MejaMakan.jpeg'
            ],[
                'idProduk' => '7',
                'idPengguna' => '1',
                'namaProduk' => 'Spatula Rainbow',
                'idKategori' => '7',
                'hargaProduk' => 10000,
                'stock' => 100,
                'detailProduk' => 'Spatula warna warni yang menarik',
                'imageAsset' => 'Spatula.jpg'
            ],
            ];

            foreach ($produk as $key => $value){
                Produk::create($value);
            }
    }
}

