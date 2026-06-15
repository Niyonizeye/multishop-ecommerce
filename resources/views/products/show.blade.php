@extends('layouts.app')

@section('content')
<div class="grid" style="grid-template-columns:1.1fr 1fr;align-items:start;">
    <div class="card">
        <img src="{{ $product->main_image_url }}" class="product-img" style="height:420px;" alt="{{ $product->name }}">
        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:12px;">
            @foreach($product->images as $image)
                <img src="{{ asset('assets/uploads/products/'.$image->image_path) }}" style="width:90px;height:90px;object-fit:cover;border-radius:10px;">
            @endforeach
        </div>
    </div>
    <div class="card">
        <div class="badge">{{ $product->category->name ?? 'Category' }}</div>
        <h1>{{ $product->name }}</h1>
        <p class="muted">Seller: {{ $product->seller->shop_name ?? 'Unknown seller' }}</p>
        <p><strong>${{ number_format($product->current_price, 2) }}</strong>
            @if($product->sale_price)
                <span class="muted" style="text-decoration:line-through;">${{ number_format($product->price, 2) }}</span>
            @endif
        </p>
        <p>{{ $product->description }}</p>
        <p><strong>Stock:</strong> {{ $product->quantity }}</p>
        <p><strong>Views:</strong> {{ $product->views }}</p>
        <p><strong>Average rating:</strong> {{ $avgRating }}/5</p>

        @auth
            @if(auth()->user()->role === 'customer')
            <form action="{{ route('customer.cart.store') }}" method="POST" style="margin-top:14px;display:flex;gap:10px;align-items:end;">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <div style="max-width:120px;">
                    <label>Quantity</label>
                    <input type="number" name="quantity" min="1" value="1">
                </div>
                <button class="btn">Add to cart</button>
            </form>
            @endif
        @else
            <a href="{{ route('login') }}" class="btn">Login to buy</a>
        @endauth
    </div>
</div>

<div class="grid grid-3" style="margin-top:24px;">
    <div class="card" style="grid-column:span 2;">
        <h2>Approved Reviews</h2>
        @forelse($approvedReviews as $review)
            <div style="padding:12px 0;border-bottom:1px solid #e5e7eb;">
                <strong>{{ $review->user->name ?? 'Customer' }}</strong>
                <span class="muted"> • {{ $review->rating }}/5</span>
                <p>{{ $review->comment }}</p>
            </div>
        @empty
            <p class="muted">No approved reviews yet.</p>
        @endforelse
    </div>
    <div class="card">
        <h2>Related</h2>
        @forelse($related as $item)
            <div style="margin-bottom:12px;">
                <a href="{{ route('products.show', $item->slug) }}">{{ $item->name }}</a>
            </div>
        @empty
            <p class="muted">No related products.</p>
        @endforelse
    </div>
</div>
@endsection
