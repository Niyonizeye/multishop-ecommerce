<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $seller = auth()->user()->sellerProfile;

        return view('seller.dashboard', [
            'seller' => $seller,
            'productCount' => Product::where('seller_id', $seller->id)->count(),
            'orderCount' => OrderItem::where('seller_id', $seller->id)->count(),
            'revenue' => OrderItem::where('seller_id', $seller->id)->sum('subtotal'),
        ]);
    }
}
