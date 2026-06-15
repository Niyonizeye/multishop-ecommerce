@extends('layouts.app')

@section('content')
<div class="card" style="max-width:860px;margin:0 auto;">
    <h1>Add Product</h1>
    <form method="POST" action="{{ route('seller.products.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="grid" style="grid-template-columns:1fr 1fr;">
            <div><label>Name</label><input name="name" value="{{ old('name') }}" required></div>
            <div><label>Category</label><select name="category_id" required><option value="">Select</option>@foreach($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach</select></div>
        </div>
        <label>Description</label><textarea name="description">{{ old('description') }}</textarea>
        <div class="grid" style="grid-template-columns:1fr 1fr 1fr 1fr;">
            <div><label>Price</label><input type="number" step="0.01" name="price" required></div>
            <div><label>Sale Price</label><input type="number" step="0.01" name="sale_price"></div>
            <div><label>Quantity</label><input type="number" name="quantity" value="0" required></div>
            <div><label>SKU</label><input name="sku"></div>
        </div>
        <label>Status</label>
        <select name="status"><option value="active">Active</option><option value="inactive">Inactive</option></select>
        <label>Images</label><input type="file" name="images[]" multiple>
        <button class="btn" style="margin-top:16px;">Save Product</button>
    </form>
</div>
@endsection
