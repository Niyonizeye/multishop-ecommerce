@extends('layouts.app')

@section('content')
<div class="card" style="max-width:460px;margin:0 auto;">
    <h1>Login</h1>
    <form method="POST" action="{{ route('login.attempt') }}">
        @csrf
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <button class="btn" style="margin-top:16px;">Sign In</button>
    </form>
    <p class="muted" style="margin-top:14px;">Demo admin after seeding: admin@shop.com / password</p>
</div>
@endsection
