<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    use HasFactory;


    protected $table = 'pesanan'; // Nama tabel di database

    protected $fillable = [
        'tanggal_pesanan',
        'produk_id',
        'customer_name',
        'contact',
        'jumlah',
        'stok_terjual',
        'total_harga',
        'status',
        'kantin_id',
        'event_id',
        'pre_order_id',
    ];


    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }
    public function kantin()
    {
        return $this->belongsTo(Kantin::class, 'kantin_id');
    }
    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function preOrder()
    {
        return $this->belongsTo(PreOrder::class, 'pre_order_id');
    }

}
