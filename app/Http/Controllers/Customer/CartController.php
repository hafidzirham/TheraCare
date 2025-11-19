<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;
use App\Models\CartItem;

class CartController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        $cartItems = CartItem::whereHas('cart', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->with('product.vendor.city')->get();

        $productIdsInCart = $cartItems->pluck('product_id')->toArray();

        $recommendations = Product::whereNotIn('id', $productIdsInCart)
                                ->inRandomOrder()
                                ->limit(8)
                                ->get();

        return view('customer.cart', [
            'items' => $cartItems,
            'recommendations' => $recommendations
        ]);
    }

    public function add(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $user = auth()->user();

        // 1. Cari cart milik user
        $cart = Cart::firstOrCreate(
            ['user_id' => $user->id]
        );

        // 2. Cari item di dalam cart
        $item = CartItem::where('cart_id', $cart->id)
                        ->where('product_id', $validated['product_id'])
                        ->first();

        if ($item) {
            // Jika produk sudah ada di cart → update quantity
            $item->update([
                'quantity' => $item->quantity + $validated['quantity']
            ]);
        } else {
            // Jika belum ada → buat item baru
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $validated['product_id'],
                'quantity' => $validated['quantity'],
            ]);
        }

        return redirect()->back()->with('success', 'Produk ditambahkan ke keranjang!');
    }

    /**
     * Hapus satu cart item (route expects CartItem $item)
     */
    public function removeItem(CartItem $item)
    {
        $item->delete();
        return back()->with('success', 'Item dihapus dari keranjang.');
    }
}
