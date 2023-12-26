<?php

namespace Database\Seeders;

use App\Models\Cart;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CartSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Cart::create([
            'namaProduk' => 'Smartphone',
            'gambar' => 'https://img.freepik.com/free-photo/phone-screen-with-abstract-marble-aesthetic_53876-145553.jpg?size=626&ext=jpg&uid=R131304995&ga=GA1.1.137370369.1698152034',
            'hargaProduk' => 100.00,
            'jumlah' => 1,
            'subtotal' => 100.00,
        ]);
    }
}
