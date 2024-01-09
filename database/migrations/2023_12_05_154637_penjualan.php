<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('penjualan', function (Blueprint $table) {
            $table->id('idPenjualan');
            $table->unsignedBigInteger('idPengguna')->index()->nullable();
            $table->unsignedBigInteger('idProduk')->index()->nullable();
            $table->unsignedBigInteger('idKurir')->index()->nullable();
            $table->integer('jumlah');
            $table->integer('totalHarga');
            $table->timestamps();

            $table->foreign('idPengguna')->references('idPengguna')->on('penggunas');
            $table->foreign('idProduk')->references('idProduk')->on('produk');
            $table->foreign('idKurir')->references('idKurir')->on('kurir');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penjualan');
    }
};
