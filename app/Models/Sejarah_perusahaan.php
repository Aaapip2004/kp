<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sejarah_Perusahaan extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang terhubung dengan model ini.
     */
    protected $table = 'sejarah_perusahaan';

    /**
     * Menonaktifkan Eloquent timestamps (created_at & updated_at).
     * Wajib dilakukan karena tabel ini tidak memiliki kolom tersebut.
     */
    public $timestamps = false;

    /**
     * Kolom yang dapat diisi secara massal.
     */
    protected $fillable = [
        'tahun',
        'judul_peristiwa',
        'deskripsi',
    ];
}