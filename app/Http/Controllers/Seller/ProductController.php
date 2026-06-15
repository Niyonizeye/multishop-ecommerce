<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $seller = auth()->user()->sellerProfile;

        return view('seller.products.index', [
            'products' => Product::with(['category', 'images'])
                ->where('seller_id', $seller->id)
                ->latest()
                ->paginate(12),
        ]);
    }

    public function create()
    {
        return view('seller.products.create', [
            'categories' => Category::where('status', 'active')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $seller = auth()->user()->sellerProfile;

        $data = $request->validate([
            'name' => ['required', 'string', 'max:200'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0.01'],
            'sale_price' => ['nullable', 'numeric', 'min:0'],
            'quantity' => ['required', 'integer', 'min:0'],
            'sku' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'in:active,inactive'],
            'images.*' => ['nullable', 'image', 'max:5120'],
        ]);

        DB::transaction(function () use ($data, $request, $seller) {
            $baseSlug = Str::slug($data['name']);
            $slug = $baseSlug;
            $counter = 1;
            while (Product::where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $counter++;
            }

            $product = Product::create([
                ...collect($data)->except('images')->all(),
                'seller_id' => $seller->id,
                'slug' => $slug,
            ]);

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $image) {
                    $filename = time() . '_' . $index . '_' . Str::random(8) . '.' . $image->getClientOriginalExtension();
                    $image->move(public_path('assets/uploads/products'), $filename);
                    $product->images()->create([
                        'image_path' => $filename,
                        'is_primary' => $index === 0,
                    ]);
                }
            }
        });

        return redirect()->route('seller.products.index')->with('success', 'Product added successfully.');
    }
}
