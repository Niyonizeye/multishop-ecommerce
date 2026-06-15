<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function create()
    {
        $items = Cart::with('product.seller')->where('user_id', auth()->id())->get();
        $subtotal = $items->sum(fn ($item) => $item->quantity * ($item->product?->current_price ?? 0));
        $shipping = $subtotal >= 50 ? 0 : 9.99;
        $tax = round($subtotal * 0.08, 2);
        $total = $subtotal + $shipping + $tax;

        return view('customer.checkout', compact('items', 'subtotal', 'shipping', 'tax', 'total'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['required', 'string'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'zip' => ['nullable', 'string', 'max:20'],
            'notes' => ['nullable', 'string'],
            'payment_method' => ['required', 'in:cod,card,paypal,bank_transfer'],
        ]);

        $items = Cart::with('product')->where('user_id', auth()->id())->get();
        abort_if($items->isEmpty(), 422, 'Cart is empty.');

        $subtotal = $items->sum(fn ($item) => $item->quantity * ($item->product?->current_price ?? 0));
        $shipping = $subtotal >= 50 ? 0 : 9.99;
        $tax = round($subtotal * 0.08, 2);
        $total = $subtotal + $shipping + $tax;

        DB::transaction(function () use ($data, $items, $total) {
            $order = Order::create([
                'user_id' => auth()->id(),
                'order_number' => 'ORD-' . strtoupper(Str::random(10)),
                'total_amount' => $total,
                'payment_method' => $data['payment_method'],
                'shipping_name' => $data['name'],
                'shipping_email' => $data['email'],
                'shipping_phone' => $data['phone'] ?? null,
                'shipping_address' => $data['address'],
                'shipping_city' => $data['city'],
                'shipping_state' => $data['state'] ?? null,
                'shipping_zip' => $data['zip'] ?? null,
                'notes' => $data['notes'] ?? null,
                'payment_status' => in_array($data['payment_method'], ['card', 'paypal']) ? 'paid' : 'pending',
            ]);

            foreach ($items as $item) {
                $price = $item->product->current_price;
                $order->items()->create([
                    'product_id' => $item->product_id,
                    'seller_id' => $item->product->seller_id,
                    'quantity' => $item->quantity,
                    'price' => $price,
                    'subtotal' => $price * $item->quantity,
                ]);

                $item->product->decrement('quantity', $item->quantity);
            }

            Payment::create([
                'order_id' => $order->id,
                'transaction_id' => strtoupper($data['payment_method']) . '-' . strtoupper(Str::random(12)),
                'amount' => $total,
                'method' => $data['payment_method'],
                'status' => in_array($data['payment_method'], ['card', 'paypal']) ? 'completed' : 'pending',
                'paid_at' => in_array($data['payment_method'], ['card', 'paypal']) ? now() : null,
                'ip_address' => request()->ip(),
            ]);

            Cart::where('user_id', auth()->id())->delete();
        });

        return redirect()->route('customer.dashboard')->with('success', 'Order placed successfully.');
    }
}
