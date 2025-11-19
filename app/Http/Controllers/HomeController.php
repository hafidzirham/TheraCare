<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class HomeController extends Controller
{
    public function index()
    {
        $firstDay = Carbon::now()->startOfMonth()->toDateString();
        $lastDay = Carbon::now()->endOfMonth()->toDateString();

        // Produk terlaris bulan ini, stok > 0
        $topProducts = Product::with(['vendor.city', 'category'])
            ->where('stock', '>', 0)
            ->select(
                'products.id', 
                'products.name', 
                'products.price', 
                'products.stock', 
                'products.image',
                'products.vendor_id',
                'products.category_id',
                DB::raw('SUM(order_items.quantity) as total_sold')
            )
            ->join('order_items', 'products.id', '=', 'order_items.product_id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereBetween('orders.order_date', [$firstDay, $lastDay])
            ->groupBy(
                'products.id',
                'products.name',
                'products.price',
                'products.stock',
                'products.image',
                'products.vendor_id',
                'products.category_id'
            )
            ->orderByDesc('total_sold')
            ->take(4)
            ->get();

        // Produk lain, stok > 0, selain terlaris
        $topProductIds = $topProducts->pluck('id')->toArray();

        $products = Product::with(['vendor.city', 'category'])
            ->where('stock', '>', 0)
            ->whereNotIn('id', $topProductIds)
            ->latest()
            ->paginate(12);

        $categories = Category::where('name', '!=', 'Obat')->get();

        return view('home', compact('topProducts', 'products', 'categories'));
    }
}