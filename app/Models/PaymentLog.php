<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentLog extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected $fillable = ['order_id', 'event', 'message', 'ip_address', 'created_at'];
}
