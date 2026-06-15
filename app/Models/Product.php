<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'seller_id', 'category_id', 'name', 'slug', 'description', 'price', 'sale_price',
        'quantity', 'sku', 'status', 'featured', 'views'
    ];

    protected $appends = ['current_price', 'main_image_url'];

    public function seller() { return $this->belongsTo(Seller::class); }
    public function category() { return $this->belongsTo(Category::class); }
    public function images() { return $this->hasMany(ProductImage::class); }
    public function reviews() { return $this->hasMany(Review::class); }

    public function getCurrentPriceAttribute(): float
    {
        return (float) ($this->sale_price ?: $this->price);
    }

    public function getMainImageUrlAttribute(): string
    {
        $image = $this->images->firstWhere('is_primary', true) ?? $this->images->first();
        return $image ? asset('assets/uploads/products/' . $image->image_path) : asset('assets/img/no-image.png');
    }
}
