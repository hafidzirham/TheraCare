<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Order;
use App\Models\Product;

class AdminDashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalUsers' => User::count(),
            'totalProducts' => Product::count(),
            'totalOrders' => Order::count(),
            'totalVendors' => User::where('role', 'vendor')->count(),

            'recentOrders' => Order::with(['customer', 'vendor'])
                ->latest()
                ->take(5)
                ->get(),

            'vendors' => User::where('role', 'vendor')->get(),
        ]);
    }
}
