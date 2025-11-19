<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductSearchController extends Controller
{
    public function search(Request $request)
    {
        $query = Product::with(['vendor.city', 'category']);
        $search = $request->q;
        $category = $request->category;

        if ($search) {
            $query->where('name', 'LIKE', "%{$search}%");
        }

        if ($category) {
            $query->where('category_id', $category);
        }

        $products = $query->paginate(20);
        $categories = Category::all();

        return view('product-search', compact('products', 'categories', 'search', 'category'));
    }
}
