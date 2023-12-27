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
        Schema::create('produk', function (Blueprint $table) {
            $table->id('idProduk');
            $table->unsignedBigInteger('idPengguna')->index()->nullable();
            $table->string('namaProduk');
            $table->unsignedBigInteger('idKategori')->index()->nullable();
            $table->integer('hargaProduk');
            $table->integer('stock');
            $table->string('detailProduk', 10000);
            $table->string('imageAsset');
            $table->timestamps();

            $table->foreign('idKategori')->references('idKategori')->on('kategori');
            $table->foreign('idPengguna')->references('idPengguna')->on('penggunas');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};
