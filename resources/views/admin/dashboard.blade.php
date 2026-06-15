@extends('layouts.app')

@section('content')
<h1>Admin Dashboard</h1>
<div class="grid grid-3">
    @foreach($stats as $label => $value)
        <div class="card"><div class="muted">{{ str_replace('_', ' ', ucfirst($label)) }}</div><strong>{{ is_numeric($value) ? number_format($value, 2) : $value }}</strong></div>
    @endforeach
</div>
<div class="grid" style="grid-template-columns:1fr 1fr;margin-top:22px;">
    <div class="card">
        <h2>Recent Orders</h2>
        <table><thead><tr><th>Order</th><th>Customer</th><th>Amount</th></tr></thead><tbody>
        @foreach($recentOrders as $order)
            <tr><td>{{ $order->order_number }}</td><td>{{ $order->user->name ?? 'N/A' }}</td><td>${{ number_format($order->total_amount, 2) }}</td></tr>
        @endforeach
        </tbody></table>
    </div>
    <div class="card">
        <h2>Pending Sellers</h2>
        <table><thead><tr><th>Shop</th><th>Owner</th><th>Status</th></tr></thead><tbody>
        @foreach($pendingSellers as $seller)
            <tr><td>{{ $seller->shop_name }}</td><td>{{ $seller->user->name ?? 'N/A' }}</td><td>{{ $seller->status }}</td></tr>
        @endforeach
        </tbody></table>
    </div>
</div>
@endsection
