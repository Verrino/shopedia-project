<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;

class Pengguna extends Model
{
    use HasFactory, HasApiTokens;

    protected $table = 'pengguna';

    protected $fillable = [
        'namaPengguna',
        'emailPengguna',
        'passwordPengguna',
        'alamatPengguna',
        'jenisKelamin',
        'rolePengguna',
    ];
}   
