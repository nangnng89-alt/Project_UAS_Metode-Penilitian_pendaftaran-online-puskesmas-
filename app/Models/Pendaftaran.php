<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    use HasFactory;

    // Nama tabel (opsional, kalau sama dengan plural model otomatis dipakai)
    protected $table = 'pendaftarans';

    // Kolom yang boleh diisi mass assignment
    protected $fillable = [
        'nama',
        'email',
        'no_hp',
        'alamat',
        'nomor_antrian',
    ];
}
