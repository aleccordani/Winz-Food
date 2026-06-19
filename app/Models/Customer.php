<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $table = 'customers';
    protected $fillable = ['nama', 'contact', 'alamat'];

    public function preOrders()
    {
        return $this->hasMany(PreOrder::class, 'customers_id');
    }
}
