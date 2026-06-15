@extends('layouts.app')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;">
    <h1>Seller Products</h1>
    <a class="btn" href="{{ route('seller.products.create') }}">Add Product</a>
</div>
<div class="grid grid-3">
    @forelse($products as $product)
        <div class="card">
            <img src="{{ $product->main_image_url }}" class="product-img" alt="{{ $product->name }}">
            <h3>{{ $product->name }}</h3>
            <p class="muted">{{ $product->category->name ?? 'Category' }}</p>
            <p>${{ number_format($product->current_price, 2) }} · stock {{ $product->quantity }}</p>
        </div>
    @empty
        <div class="card">No products yet.</div>
    @endforelse
</div>
<div style="margin-top:20px;">{{ $products->links() }}</div>
@endsection
