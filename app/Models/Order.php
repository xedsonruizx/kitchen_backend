<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = ['table_number', 'status', 'subtotal', 'tax_rate', 'tax_amount', 'total'];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
