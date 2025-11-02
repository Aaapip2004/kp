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
        // Nama tabel sebaiknya jamak (plural) sesuai konvensi Laravel
        Schema::create('libraries', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Untuk kolom Judul
            $table->text('description'); // Untuk kolom isi(Deskripsi)
            
            // Kolom untuk 'siapa yang upload' (relasi ke tabel users)
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            
            // timestamps() sudah mencakup 'waktu upload' (created_at)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('libraries');
    }
};