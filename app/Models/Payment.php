<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id', 'transaction_id', 'card_last4', 'card_brand', 'card_holder', 'paypal_email',
        'bank_reference', 'paid_at', 'ip_address', 'amount', 'method', 'status', 'notes'
    ];

    public function order() { return $this->belongsTo(Order::class); }
}
