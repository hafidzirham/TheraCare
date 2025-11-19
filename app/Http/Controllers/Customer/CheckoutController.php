<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\City;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    // Tampilkan halaman checkout dari CART
    public function index()
    {
        $cart = Cart::with('items.product.vendor')
            ->where('user_id', auth()->id())
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('customer.cart')
                ->with('error', 'Keranjang kamu kosong.');
        }

        return view('customer.checkout', [
            'cart'          => $cart,
            'items'         => $cart->items,
            'cities'        => City::all(),
            'buyNowProduct' => null,
            'quantity'      => null,
        ]);
    }

    // Proses checkout CART
    public function store(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'receiver_name'    => 'required|string|max:255',
            'receiver_phone'   => 'required|string|max:20',
            'address'          => 'required|string',
            'city_id'          => 'required|exists:cities,id',
            'payment_method'   => 'required|in:cod,debit',
            'selected_items'   => 'required|array',
        ]);

        $cart = Cart::with('items.product.vendor')
            ->where('user_id', $user->id)
            ->firstOrFail();

        $selectedIds = $request->selected_items;
        $cartItems  = $cart->items->whereIn('id', $selectedIds);

        if ($cartItems->isEmpty()) {
            return back()->with('error', 'Tidak ada item yang dipilih.');
        }

        // Validasi COD hanya untuk vendor di kota yang sama
        if ($request->payment_method === 'cod') {
            foreach ($cartItems->groupBy('product.vendor_id') as $vendorItems) {
                $vendor = $vendorItems->first()->product->vendor;

                if ($vendor->city_id != $request->city_id) {
                    return back()->with('error',
                        "COD hanya tersedia untuk vendor {$vendor->name} pada kota pengiriman yang sama."
                    );
                }
            }
        }

        // Validasi stok
        foreach ($cartItems as $ci) {
            if ($ci->product->stock < $ci->quantity) {
                return back()->with('error', 'Stok tidak cukup untuk ' . $ci->product->name);
            }
        }

        // Hitung total
        $total = $cartItems->sum(fn ($i) => $i->product->price * $i->quantity);

        // Tentukan status awal
        $initialStatus = $request->payment_method === 'cod'
            ? 'tertunda'
            : 'menunggu_pembayaran';

        // Buat order
        $order = Order::create([
            'customer_id'        => $user->id,
            'vendor_id'          => $cartItems->first()->product->vendor_id,
            'order_code'         => 'ORD' . time() . rand(100, 999),
            'order_date'         => now()->toDateString(),
            'payment_method'     => $request->payment_method,
            'total_price'        => $total,
            'order_status'       => $initialStatus,

            // Address final dari input checkout
            'receiver_name'      => $request->receiver_name,
            'receiver_phone'     => $request->receiver_phone,
            'receiver_address'   => $request->address,
            'receiver_city_id'   => $request->city_id,
        ]);

        // Simpan item order
        foreach ($cartItems as $ci) {
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $ci->product_id,
                'quantity'   => $ci->quantity,
                'price'      => $ci->product->price,
                'vendor_id'  => $ci->product->vendor_id,
            ]);

            $ci->product->decrement('stock', $ci->quantity);
        }

        // Hapus item dari cart
        $cart->items()->whereIn('id', $selectedIds)->delete();

        $message = $request->payment_method === 'cod'
            ? 'Order COD berhasil dibuat. Menunggu persetujuan admin/vendor.'
            : 'Checkout berhasil. Order #' . $order->order_code;

        return redirect()->route('customer.orders.index')->with('success', $message);
    }

}
