@extends('layouts.app')

@section('content')
<h1>Seller Dashboard</h1>
<div class="grid grid-3">
    <div class="card"><div class="muted">Shop</div><strong>{{ $seller->shop_name ?? 'Pending seller profile' }}</strong></div>
    <div class="card"><div class="muted">Products</div><strong>{{ $productCount }}</strong></div>
    <div class="card"><div class="muted">Order items</div><strong>{{ $orderCount }}</strong></div>
    <div class="card"><div class="muted">Revenue</div><strong>${{ number_format($revenue, 2) }}</strong></div>
</div>
<p style="margin-top:18px;"><a class="btn" href="{{ route('seller.products.index') }}">Manage Products</a></p>
@endsection
