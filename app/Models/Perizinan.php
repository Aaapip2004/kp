<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perizinan extends Model
{
    use HasFactory;

    /**
     * Menentukan nama tabel yang terhubung dengan model ini.
     * Secara default, Laravel akan mencari tabel 'perizinans' (plural).
     * Karena nama tabel kita 'perizinan' (singular), kita perlu menentukannya secara eksplisit.
     */
    protected $table = 'perizinan';

    /**
     * Kolom yang diizinkan untuk diisi secara massal (mass assignment).
     * Ini penting untuk keamanan saat menggunakan metode create() atau update().
     */
    protected $fillable = [
        'kategori',
        // 'nomor_izin', // Dihapus
        // 'tanggal_berlaku', // Dihapus
        // 'tanggal_kadaluarsa', // Dihapus
        'keterangan',
        'file_path',
    ];
}