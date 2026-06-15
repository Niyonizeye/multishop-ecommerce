<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Seller;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::with(['category', 'seller', 'images'])
            ->where('status', 'active')
            ->whereHas('seller', fn ($q) => $q->where('status', 'approved'))
            ->latest()
            ->take(8)
            ->get();

        return view('home', [
            'featuredProducts' => $featuredProducts,
            'categories' => Category::where('status', 'active')->take(6)->get(),
            'totalProducts' => Product::where('status', 'active')->count(),
            'totalSellers' => Seller::where('status', 'approved')->count(),
            'totalOrders' => Order::count(),
        ]);
    }
}
