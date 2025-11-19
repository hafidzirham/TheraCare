<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\City;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class CheckoutBuyNowController extends Controller
{
    // Tampilkan halaman checkout khusus BUY NOW
    public function show(Product $product, Request $request)
    {
        $qty = $request->input('quantity', 1);

        return view('customer.checkout', [
            'cart'          => null,
            'items'         => collect([]),
            'buyNowProduct' => $product,
            'quantity'      => $qty,
            'cities'        => City::all(),
        ]);
    }

    // Proses checkout BUY NOW
    public function process(Request $request, Product $product)
    {
        $request->validate([
            'quantity'       => 'required|numeric|min:1|max:' . $product->stock,
            'payment_method' => 'required|in:debit,cod',
            'receiver_name'  => 'required|string|max:255',
            'receiver_phone' => 'required|string|max:20',
            'address'        => 'required|string',
            'city_id'        => 'required|exists:cities,id',
        ]);


        $user = auth()->user();
        $qty = $request->quantity;

        if ($product->stock < $qty) {
            return back()->with('error', 'Stok tidak cukup.');
        }

        // Validasi COD vendor = kota
        if ($request->payment_method === 'cod') {
            if ($product->vendor->city_id != $request->city_id) {
                return back()->with('error',
                    "COD hanya tersedia di kota yang sama dengan vendor."
                );
            }
        }

        $initialStatus = $request->payment_method === 'cod'
            ? 'tertunda'
            : 'menunggu_pembayaran';

        // Buat order
        $order = Order::create([
            'customer_id'     => $user->id,
            'vendor_id'       => $product->vendor_id,
            'order_code'      => 'ORD' . time() . rand(100, 999),
            'order_date'      => now()->toDateString(),
            'payment_method'  => $request->payment_method,
            'total_price'     => $product->price * $qty,
            'order_status'    => $initialStatus,
            'receiver_name'   => $request->receiver_name,
            'receiver_phone'  => $request->receiver_phone,
            'receiver_address'=> $request->address,
            'receiver_city_id'=> $request->city_id,
        ]);

        // Buat item order
        OrderItem::create([
            'order_id'   => $order->id,
            'product_id' => $product->id,
            'quantity'   => $qty,
            'price'      => $product->price,
            'vendor_id'  => $product->vendor_id,
        ]);

        // Kurangi stok
        $product->decrement('stock', $qty);

        // Pesan berbeda berdasarkan metode pembayaran
        $message = $request->payment_method === 'cod'
            ? 'Order COD berhasil dibuat. Menunggu persetujuan admin/vendor.'
            : 'Pembelian berhasil. Order #' . $order->order_code;

        return redirect()->route('customer.orders.index')
            ->with('success', $message);
    }
}
