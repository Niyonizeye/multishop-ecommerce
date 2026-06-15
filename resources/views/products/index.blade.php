@extends('layouts.app')

@section('content')
<div class="card" style="margin-bottom:20px;">
    <form method="GET" class="grid" style="grid-template-columns:2fr 1fr 1fr 1fr 1fr auto;align-items:end;">
        <div>
            <label>Search</label>
            <input name="q" value="{{ request('q') }}" placeholder="Search products">
        </div>
        <div>
            <label>Category</label>
            <select name="category">
                <option value="">All</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div><label>Min price</label><input type="number" step="0.01" name="min_price" value="{{ request('min_price') }}"></div>
        <div><label>Max price</label><input type="number" step="0.01" name="max_price" value="{{ request('max_price') }}"></div>
        <div>
            <label>Sort</label>
            <select name="sort">
                <option value="newest">Newest</option>
                <option value="price_low" @selected(request('sort') === 'price_low')>Price low</option>
                <option value="price_high" @selected(request('sort') === 'price_high')>Price high</option>
                <option value="popular" @selected(request('sort') === 'popular')>Popular</option>
            </select>
        </div>
        <div><button class="btn">Filter</button></div>
    </form>
</div>

<div class="grid grid-3">
    @forelse($products as $product)
        <div class="card">
            <img src="{{ $product->main_image_url }}" class="product-img" alt="{{ $product->name }}">
            <div class="badge" style="margin-top:10px;">{{ $product->category->name ?? 'Category' }}</div>
            <h3>{{ $product->name }}</h3>
            <p class="muted">{{ Str::limit($product->description, 90) }}</p>
            <p><strong>${{ number_format($product->current_price, 2) }}</strong></p>
            <a class="btn" href="{{ route('products.show', $product->slug) }}">View product</a>
        </div>
    @empty
        <div class="card">No products found.</div>
    @endforelse
</div>

<div style="margin-top:20px;">{{ $products->links() }}</div>
@endsection
