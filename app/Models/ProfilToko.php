<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfilToko extends Model
{
    use HasFactory;

    protected $table = 'profil_toko';

    protected $fillable = [
        'nama_toko',
        'deskripsi',
        'alamat',
        'kontak',
        'logo',
        'facebook',
        'instagram',
        'twitter',
        'whatsapp',
    ];
}
