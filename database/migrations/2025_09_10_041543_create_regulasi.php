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
        Schema::create('regulasi', function (Blueprint $table) {
            $table->id(); // Kolom ID (Primary Key, Auto-increment)
            $table->string('judul'); // Kolom untuk judul peraturan, Varchar(255)
            $table->text('deskripsi')->nullable(); // Kolom untuk deskripsi, bisa panjang dan boleh kosong
            $table->string('lokasi_file'); // Kolom untuk menyimpan path/URL file
            $table->string('ukuran_file', 20)->nullable(); // Kolom untuk ukuran file, Varchar(20) dan boleh kosong
            $table->unsignedInteger('jumlah_unduh')->default(0); // Kolom untuk counter download, default 0
            $table->timestamps(); // Membuat kolom created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('regulasi');
    }
};