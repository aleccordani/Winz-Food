<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class PreOrder extends Model
{
    use HasFactory;

    protected $table = 'pre_order'; // Nama tabel di database
    protected $primaryKey = 'id';   // Nama primary key (default: 'id')
    public $incrementing = true;    // ID auto-increment
    protected $keyType = 'int';     // Tipe data primary key

    protected $fillable = [
        'customer_id',
        'ready_date',
        'status',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function pesanan()
    {
        return $this->hasOne(Pesanan::class, 'pre_order_id');
    }
}
