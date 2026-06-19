<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;
    protected $table = 'event'; // Nama tabel di database
    protected $fillable = [
        'nama',
        'deskripsi',
        'tanggal',
        'tanggal_berakhir',
        'lokasi',
    ];

    public function pesanan()
    {
        return $this->hasMany(Pesanan::class, 'event_id');
    }
}
