<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CommissionSetting extends Model
{
    use HasFactory;

    protected $fillable = ['seller_id', 'rate', 'is_active', 'note'];
    public function seller() { return $this->belongsTo(Seller::class); }
}
