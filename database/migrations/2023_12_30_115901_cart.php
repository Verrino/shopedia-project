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
        Schema::create('carts', function (Blueprint $table) {
            $table->id('idCart');
            $table->unsignedBigInteger('idPengguna')->index()->nullable();
            $table->unsignedBigInteger('idProduk')->index()->nullable();
            $table->string('namaProduk');
            $table->string('gambar');
            $table->decimal('hargaProduk', 10, 2);
            $table->integer('jumlah');
            $table->decimal('subtotal', 10, 2);
            $table->decimal('totalPrice', 10, 2)->default(0);
            $table->timestamps();

            $table->foreign('idPengguna')->references('idPengguna')->on('penggunas');
            $table->foreign('idProduk')->references('idProduk')->on('produk');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};
