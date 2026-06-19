<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kantin extends Model
{
    use HasFactory;

    protected $table = 'kantin'; // Nama tabel di database

    protected $fillable = [
        'nama_kantin',
        'tanggal',
        'stok_terjual',
    ];

    public function pesanan()
    {
        return $this->hasMany(Pesanan::class, 'kantin_id');
    }

}
