<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Order extends Model
{
    protected $fillable = [
        'customer_name',
        'customer_email',
        'customer_address',
        'product_id',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
