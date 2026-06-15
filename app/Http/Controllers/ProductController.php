<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'seller', 'images'])
            ->where('status', 'active')
            ->whereHas('seller', fn ($q) => $q->where('status', 'approved'));

        if ($request->filled('q')) {
            $q = $request->string('q');
            $query->where(fn ($sub) => $sub
                ->where('name', 'like', "%{$q}%")
                ->orWhere('description', 'like', "%{$q}%"));
        }

        if ($request->integer('category')) {
            $query->where('category_id', $request->integer('category'));
        }

        if ($request->integer('seller')) {
            $query->where('seller_id', $request->integer('seller'));
        }

        if ($request->filled('min_price')) {
            $query->whereRaw('COALESCE(sale_price, price) >= ?', [(float) $request->min_price]);
        }

        if ($request->filled('max_price')) {
            $query->whereRaw('COALESCE(sale_price, price) <= ?', [(float) $request->max_price]);
        }

        match ($request->get('sort', 'newest')) {
            'price_low' => $query->orderByRaw('COALESCE(sale_price, price) ASC'),
            'price_high' => $query->orderByRaw('COALESCE(sale_price, price) DESC'),
            'popular' => $query->orderByDesc('views'),
            default => $query->latest(),
        };

        return view('products.index', [
            'products' => $query->paginate(12)->withQueryString(),
            'categories' => Category::where('status', 'active')->get(),
        ]);
    }

    public function show(Product $product)
    {
        abort_unless($product->status === 'active' && optional($product->seller)->status === 'approved', 404);

        $product->load(['category', 'seller.user', 'images', 'reviews.user']);
        $product->increment('views');

        $approvedReviews = $product->reviews->where('status', 'approved');
        $related = Product::with(['images'])
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('status', 'active')
            ->take(4)
            ->get();

        return view('products.show', [
            'product' => $product,
            'approvedReviews' => $approvedReviews,
            'avgRating' => round($approvedReviews->avg('rating') ?: 0, 1),
            'related' => $related,
        ]);
    }
}
