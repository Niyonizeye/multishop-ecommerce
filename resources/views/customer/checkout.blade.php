@extends('layouts.app')

@section('content')
<h1>Checkout</h1>
<div class="grid" style="grid-template-columns:1.4fr 1fr;align-items:start;">
    <div class="card">
        <form method="POST" action="{{ route('customer.checkout.store') }}">
            @csrf
            <div class="grid" style="grid-template-columns:1fr 1fr;">
                <div><label>Name</label><input name="name" value="{{ old('name', auth()->user()->name) }}" required></div>
                <div><label>Email</label><input name="email" value="{{ old('email', auth()->user()->email) }}" required></div>
            </div>
            <label>Phone</label><input name="phone" value="{{ old('phone', auth()->user()->phone) }}">
            <label>Address</label><input name="address" value="{{ old('address') }}" required>
            <div class="grid" style="grid-template-columns:1fr 1fr 1fr;">
                <div><label>City</label><input name="city" value="{{ old('city') }}" required></div>
                <div><label>State</label><input name="state" value="{{ old('state') }}"></div>
                <div><label>ZIP</label><input name="zip" value="{{ old('zip') }}"></div>
            </div>
            <label>Payment Method</label>
            <select name="payment_method">
                <option value="cod">Cash on Delivery</option>
                <option value="card">Card</option>
                <option value="paypal">PayPal</option>
                <option value="bank_transfer">Bank Transfer</option>
            </select>
            <label>Notes</label><textarea name="notes">{{ old('notes') }}</textarea>
            <button class="btn" style="margin-top:16px;">Place Order</button>
        </form>
    </div>
    <div class="card">
        <h2>Order Summary</h2>
        @foreach($items as $item)
            <div style="display:flex;justify-content:space-between;gap:10px;margin-bottom:8px;">
                <span>{{ $item->product->name ?? 'Product' }} × {{ $item->quantity }}</span>
                <strong>${{ number_format(($item->product->current_price ?? 0) * $item->quantity, 2) }}</strong>
            </div>
        @endforeach
        <hr>
        <p>Subtotal: ${{ number_format($subtotal, 2) }}</p>
        <p>Shipping: ${{ number_format($shipping, 2) }}</p>
        <p>Tax: ${{ number_format($tax, 2) }}</p>
        <p><strong>Total: ${{ number_format($total, 2) }}</strong></p>
    </div>
</div>
@endsection
