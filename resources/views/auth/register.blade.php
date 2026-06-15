@extends('layouts.app')

@section('content')
<div class="card" style="max-width:640px;margin:0 auto;">
    <h1>Create account</h1>
    <form method="POST" action="{{ route('register.store') }}">
        @csrf
        <div class="grid" style="grid-template-columns:1fr 1fr;">
            <div><label>Name</label><input type="text" name="name" value="{{ old('name') }}" required></div>
            <div><label>Phone</label><input type="text" name="phone" value="{{ old('phone') }}"></div>
        </div>
        <label>Email</label><input type="email" name="email" value="{{ old('email') }}" required>
        <div class="grid" style="grid-template-columns:1fr 1fr;">
            <div><label>Password</label><input type="password" name="password" required></div>
            <div><label>Confirm password</label><input type="password" name="password_confirmation" required></div>
        </div>
        <label>Role</label>
        <select name="role" id="roleField" onchange="document.getElementById('sellerFields').style.display=this.value==='seller'?'block':'none'">
            <option value="customer" @selected(old('role', $type) === 'customer')>Customer</option>
            <option value="seller" @selected(old('role', $type) === 'seller')>Seller</option>
        </select>
        <div id="sellerFields" style="display:{{ old('role', $type) === 'seller' ? 'block' : 'none' }};">
            <label>Shop name</label><input type="text" name="shop_name" value="{{ old('shop_name') }}">
            <label>Shop description</label><textarea name="shop_description">{{ old('shop_description') }}</textarea>
        </div>
        <button class="btn" style="margin-top:16px;">Create account</button>
    </form>
</div>
@endsection
