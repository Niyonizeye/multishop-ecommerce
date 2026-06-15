@extends('layouts.app')

@section('content')
<h1>Customer Dashboard</h1>
<div class="grid grid-3">
    <div class="card"><div class="muted">Orders</div><strong>{{ $orderCount }}</strong></div>
    <div class="card"><div class="muted">Cart</div><a href="{{ route('customer.cart.index') }}">Open cart</a></div>
    <div class="card"><div class="muted">Checkout</div><a href="{{ route('customer.checkout.create') }}">Go to checkout</a></div>
</div>
<div class="card" style="margin-top:20px;">
    <h2>Recent Orders</h2>
    <table><thead><tr><th>Order</th><th>Status</th><th>Total</th></tr></thead><tbody>
        @forelse($recentOrders as $order)
            <tr><td>{{ $order->order_number }}</td><td>{{ $order->status }}</td><td>${{ number_format($order->total_amount, 2) }}</td></tr>
        @empty
            <tr><td colspan="3">No orders yet.</td></tr>
        @endforelse
    </tbody></table>
</div>
@endsection
