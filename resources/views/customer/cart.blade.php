@extends('layouts.app')

@section('content')
<h1>Your Cart</h1>
<div class="grid" style="grid-template-columns:2fr 1fr;align-items:start;">
    <div class="card">
        <table><thead><tr><th>Product</th><th>Qty</th><th>Total</th><th></th></tr></thead><tbody>
            @forelse($items as $item)
                <tr>
                    <td>{{ $item->product->name ?? 'Deleted product' }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>${{ number_format(($item->product->current_price ?? 0) * $item->quantity, 2) }}</td>
                    <td>
                        <form action="{{ route('customer.cart.destroy', $item->id) }}" method="POST">@csrf @method('DELETE')<button class="btn btn-secondary">Remove</button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">Your cart is empty.</td></tr>
            @endforelse
        </tbody></table>
    </div>
    <div class="card">
        <h2>Summary</h2>
        <p>Subtotal: <strong>${{ number_format($subtotal, 2) }}</strong></p>
        <a class="btn" href="{{ route('customer.checkout.create') }}">Proceed to checkout</a>
    </div>
</div>
@endsection
