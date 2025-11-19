<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\City;

class VendorProductController extends Controller
{
    public function index(Request $request)
    {
        $vendorId = auth()->id();
        $query = Product::with('category')->where('vendor_id', $vendorId);

        // SEARCH: blade mengirim 'search' untuk nama produk (kolom: name)
        if ($search = $request->get('search')) {
            $query->where('name', 'like', "%{$search}%");
        }

        // FILTER kategori: blade mengirim 'category' = category_id
        if ($category = $request->get('category')) {
            $query->where('category_id', $category);
        }

        // SORT: blade mengirim 'sort' & 'order'
        $sort = $request->get('sort');
        $order = $request->get('order', 'asc');

        if ($sort) {
            // mapping sederhana / pengamanan nama kolom
            $allowed = ['name', 'price', 'stock', 'created_at', 'category_name'];
            if (! in_array($sort, $allowed)) {
                $sort = 'created_at';
            }

            if ($sort === 'category_name') {
                // Sort by category name — gunakan join dan select products.* untuk paginate tetap aman
                $query->leftJoin('categories as c', 'products.category_id', '=', 'c.id')
                      ->select('products.*')
                      ->orderBy('c.name', $order);
            } else {
                // pastikan kolom mengacu ke tabel products
                $query->orderBy("products.{$sort}", $order);
            }
        } else {
            // default: terbaru (created_at desc)
            $query->orderBy('products.created_at', 'desc');
        }

        $products = $query->paginate(10)->withQueryString();
        $categories = Category::all();

        return view('vendor.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        $cities = City::all();
        return view('vendor.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'price' => 'required',
            'stock' => 'required',
            'description' => 'required',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data['vendor_id'] = auth()->id();
        $data['price'] = str_replace('.', '', $data['price']);

        if ($request->hasFile('images')) {
            $images = [];
            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');
                $images[] = $path;
            }
            $data['image'] = implode(',', $images);
        }

        Product::create($data);

        return redirect()->route('vendor.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        $cities = City::all();
        return view('vendor.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->all();

        if (isset($data['price'])) {
            $data['price'] = str_replace('.', '', $data['price']);
        }

        if ($request->hasFile('images')) {
            $images = $product->image ? explode(',', $product->image) : [];
            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');
                $images[] = $path;
            }
            $data['image'] = implode(',', $images);
        }

        $product->update($data);

        return redirect()->route('vendor.products.index')->with('success', 'Produk berhasil diupdate.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return back()->with('success', 'Produk berhasil dihapus.');
    }
}
