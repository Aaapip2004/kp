<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisiMisi extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang terhubung dengan model ini.
     * Perlu didefinisikan karena nama tabel tidak jamak (bukan 'visi_misis').
     */
    protected $table = 'visi_misi';

    /**
     * Kolom yang dapat diisi secara massal (mass assignable).
     */
    protected $fillable = [
        'visi',
        'misi',
        'tujuan_pbph',
        'url_gambar_struktur_organisasi',
    ];
}