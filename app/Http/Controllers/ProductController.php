<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    /**
     * Halaman browse semua produk
     */
    public function browse()
    {
        return view('product.browse', [
            'products' => Product::with([
                'vendor',
                'vendor.city',
                'category'
            ])->paginate(20),

            'categories' => Category::all()
        ]);
    }

    /**
     * Halaman detail produk
     */
    public function show(Product $product)
    {
        $product->load([
            'category',
            'vendor.city',
            'feedback.customer'
        ]);

        return view('product-detail', compact('product'));
    }
}
