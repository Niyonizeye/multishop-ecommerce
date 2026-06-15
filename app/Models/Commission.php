<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commission extends Model
{
    use HasFactory;

    protected $fillable = ['order_id', 'order_item_id', 'seller_id', 'product_id', 'sale_amount', 'rate', 'commission_amount', 'seller_earnings', 'status', 'paid_out_at'];
}
