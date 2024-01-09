<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;
    protected $table = 'produk';
    protected $primaryKey = 'idProduk';

    protected $fillable = [
        'idPengguna',
        'namaProduk',
        'idKategori',
        'hargaProduk',
        'stock',
        'detailProduk',
        'imageAsset',
    ];
}
