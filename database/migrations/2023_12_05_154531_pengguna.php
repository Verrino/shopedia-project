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
        Schema::create('pengguna', function (Blueprint $table) {
            $table->id('idPengguna');
            $table->string('namaPengguna');
            $table->string('emailPengguna')->unique();
            $table->string('passwordPengguna');
            $table->string('alamatPengguna');
            $table->enum('jenisKelamin', ['L', 'P']);
            $table->string('rolePengguna');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengguna');
    }
};
