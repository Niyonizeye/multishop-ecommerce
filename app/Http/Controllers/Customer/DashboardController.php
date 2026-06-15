<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        return view('customer.dashboard', [
            'orderCount' => $user->orders()->count(),
            'recentOrders' => $user->orders()->latest()->take(5)->get(),
        ]);
    }
}
