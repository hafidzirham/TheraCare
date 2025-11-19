<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\Feedback;

class VendorDashboardController extends Controller
{
    public function index()
    {
        $vendorId = auth()->id();

        $products = Product::where('vendor_id', $vendorId)->count();
        $orders = Order::where('vendor_id', $vendorId)->count();

        $recentOrders = Order::with('customer') // pastikan relasi customer dimuat
                            ->where('vendor_id', $vendorId)
                            ->latest()
                            ->take(5)
                            ->get();

        $averageRating = Feedback::where('vendor_id', $vendorId)->avg('rating');

        return view('vendor.dashboard', compact('products', 'orders', 'recentOrders', 'averageRating'));
    }

}
