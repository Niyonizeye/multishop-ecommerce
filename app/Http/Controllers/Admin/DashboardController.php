<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Seller;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'stats' => [
                'total_sellers' => Seller::count(),
                'approved_sellers' => Seller::where('status', 'approved')->count(),
                'pending_sellers' => Seller::where('status', 'pending')->count(),
                'total_customers' => User::where('role', 'customer')->count(),
                'total_products' => Product::count(),
                'total_orders' => Order::count(),
                'total_revenue' => Order::where('status', '!=', 'cancelled')->sum('total_amount'),
            ],
            'recentOrders' => Order::with('user')->latest()->take(8)->get(),
            'pendingSellers' => Seller::with('user')->where('status', 'pending')->latest()->take(5)->get(),
        ]);
    }
}
