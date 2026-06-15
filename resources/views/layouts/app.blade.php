<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'MultiShop Laravel' }}</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <style>
        body{font-family:Arial,sans-serif;margin:0;background:#f7f7fb;color:#222}
        .container{max-width:1180px;margin:0 auto;padding:0 20px}
        .nav{background:#111827;color:#fff;padding:14px 0}.nav a{color:#fff;text-decoration:none;margin-right:16px}
        .grid{display:grid;gap:20px}.grid-3{grid-template-columns:repeat(auto-fit,minmax(240px,1fr))}
        .card{background:#fff;border-radius:14px;padding:20px;box-shadow:0 8px 24px rgba(0,0,0,.06)}
        .btn{display:inline-block;padding:10px 16px;border-radius:10px;background:#4f46e5;color:#fff;text-decoration:none;border:none;cursor:pointer}
        .btn-secondary{background:#374151}.muted{color:#6b7280}.badge{display:inline-block;padding:4px 8px;background:#eef2ff;border-radius:999px;font-size:12px}
        .alert{padding:12px 14px;border-radius:10px;margin:16px 0}.alert-success{background:#dcfce7;color:#166534}.alert-error{background:#fee2e2;color:#991b1b}
        table{width:100%;border-collapse:collapse}th,td{padding:10px;border-bottom:1px solid #e5e7eb;text-align:left}
        input,select,textarea{width:100%;padding:10px;border:1px solid #d1d5db;border-radius:10px;box-sizing:border-box}label{display:block;margin:10px 0 6px}
        .product-img{width:100%;height:220px;object-fit:cover;border-radius:12px;background:#f3f4f6}
        .hero{padding:56px 0}.hero h1{font-size:42px;margin:0 0 12px}.stats{display:flex;gap:16px;flex-wrap:wrap;margin-top:24px}.stats .card{min-width:180px}
    </style>
</head>
<body>
    <div class="nav">
        <div class="container" style="display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;">
            <div>
                <a href="{{ route('home') }}"><strong>MultiShop Laravel</strong></a>
                <a href="{{ route('products.index') }}">Products</a>
                @auth
                    @if(auth()->user()->role === 'admin')<a href="{{ route('admin.dashboard') }}">Admin</a>@endif
                    @if(auth()->user()->role === 'seller')<a href="{{ route('seller.dashboard') }}">Seller</a>@endif
                    @if(auth()->user()->role === 'customer')<a href="{{ route('customer.dashboard') }}">Customer</a>@endif
                @endauth
            </div>
            <div>
                @auth
                    <span style="margin-right:12px">{{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" style="display:inline">@csrf <button class="btn btn-secondary">Logout</button></form>
                @else
                    <a href="{{ route('login') }}">Login</a>
                    <a href="{{ route('register') }}" class="btn">Register</a>
                @endauth
            </div>
        </div>
    </div>

    <div class="container">
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="alert alert-error">{{ $errors->first() }}</div>@endif
    </div>

    <main class="container" style="padding:28px 0 60px;">
        @yield('content')
    </main>
</body>
</html>
