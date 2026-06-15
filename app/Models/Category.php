<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected $fillable = ['name', 'slug', 'description', 'image', 'status', 'created_at'];

    public function products() { return $this->hasMany(Product::class); }
}
