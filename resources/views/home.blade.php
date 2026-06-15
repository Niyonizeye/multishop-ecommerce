@extends('layouts.app')

@section('content')
<section class="hero">
    <div class="card" style="padding:32px;">
        <span class="badge">Converted from the legacy PHP project</span>
        <h1>Shop from thousands of sellers</h1>
        <p class="muted">This Laravel starter keeps the same multi-vendor structure: home, product catalog, customer cart/checkout, seller product management, and admin dashboard.</p>
        <div style="margin-top:18px;display:flex;gap:12px;flex-wrap:wrap;">
            <a href="{{ route('products.index') }}" class="btn">Start Shopping</a>
            <a href="{{ route('register') }}?type=seller" class="btn btn-secondary">Become a Seller</a>
        </div>
        <div class="stats">
            <div class="card"><strong>{{ $totalProducts }}</strong><div class="muted">Products</div></div>
            <div class="card"><strong>{{ $totalSellers }}</strong><div class="muted">Approved sellers</div></div>
            <div class="card"><strong>{{ $totalOrders }}</strong><div class="muted">Orders</div></div>
        </div>
    </div>
</section>

<section>
    <h2>Categories</h2>
    <div class="grid grid-3">
        @foreach($categories as $category)
            <div class="card">
                <div class="badge">{{ $category->status }}</div>
                <h3>{{ $category->name }}</h3>
                <p class="muted">{{ $category->description }}</p>
                <a href="{{ route('products.index', ['category' => $category->id]) }}">Browse</a>
            </div>
        @endforeach
    </div>
</section>

<section style="margin-top:28px;">
    <h2>Latest Products</h2>
    <div class="grid grid-3">
        @forelse($featuredProducts as $product)
            <div class="card">
                <img src="{{ $product->main_image_url }}" class="product-img" alt="{{ $product->name }}">
                <div class="badge" style="margin-top:10px;">{{ $product->category->name ?? 'Category' }}</div>
                <h3>{{ $product->name }}</h3>
                <p class="muted">by {{ $product->seller->shop_name ?? 'Seller' }}</p>
                <p><strong>${{ number_format($product->current_price, 2) }}</strong></p>
                <a class="btn" href="{{ route('products.show', $product->slug) }}">View</a>
            </div>
        @empty
            <div class="card">No products yet. Run migrations and seeders, then add products from the seller panel.</div>
        @endforelse
    </div>
</section>
@endsection
