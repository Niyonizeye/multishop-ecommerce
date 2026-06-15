<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CommissionPayout extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected $fillable = ['seller_id', 'amount', 'commission_total', 'period_from', 'period_to', 'method', 'reference', 'note', 'created_by', 'created_at'];
}
