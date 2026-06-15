<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $items = Cart::with('product.images')
            ->where('user_id', auth()->id())
            ->get();

        $subtotal = $items->sum(fn ($item) => $item->quantity * ($item->product?->current_price ?? 0));

        return view('customer.cart', compact('items', 'subtotal'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $product = Product::findOrFail($data['product_id']);
        $cart = Cart::firstOrNew([
            'user_id' => auth()->id(),
            'product_id' => $product->id,
        ]);
        $cart->quantity = ($cart->exists ? $cart->quantity : 0) + $data['quantity'];
        $cart->save();

        return back()->with('success', 'Product added to cart.');
    }

    public function destroy(Cart $cart)
    {
        abort_unless($cart->user_id === auth()->id(), 403);
        $cart->delete();

        return back()->with('success', 'Item removed from cart.');
    }
}
