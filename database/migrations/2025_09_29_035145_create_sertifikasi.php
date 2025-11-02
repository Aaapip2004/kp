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
        Schema::create('sertifikasi', function (Blueprint $table) {
            $table->id(); // Kolom ID auto-increment (Primary Key)
            $table->string('gambar'); // Kolom untuk menyimpan path/nama file gambar
            $table->string('judul'); // Kolom untuk judul sertifikasi
            $table->text('deskripsi')->nullable(); // Kolom untuk deskripsi (bisa lebih panjang dari string biasa)
            $table->timestamps(); // Membuat kolom 'created_at' dan 'updated_at' secara otomatis
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sertifikasi');
    }
};