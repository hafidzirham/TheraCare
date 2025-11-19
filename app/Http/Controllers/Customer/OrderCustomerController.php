<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderCustomerController extends Controller
{
    /**
     * List orders for authenticated customer.
     */
    public function index(Request $request)
    {
        $orders = Order::with(['vendor', 'items.product', 'city'])
            ->where('customer_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->appends($request->query());

        return view('customer.orders.index', compact('orders'));
    }

    /**
     * Show single order (nota / ringkasan).
     */
    public function show(Order $order)
    {
        // Pastikan pemilik
        if ($order->customer_id !== auth()->id()) {
            abort(403);
        }

        // Load relations yang dibutuhkan di blade customer/show
        $order->load('vendor', 'items.product', 'city', 'feedback');

        return view('customer.orders.show', compact('order'));
    }

    /**
     * Cancel an order (customer action).
     * Will restore product stock and set status -> dibatalkan.
     */
    public function cancel(Request $request, Order $order)
    {
        if ($order->customer_id !== auth()->id()) {
            abort(403);
        }

        // Tidak bisa cancel jika sudah dalam pengiriman atau selesai atau sudah dibatalkan
        if (in_array($order->order_status, ['dalam_perjalanan', 'selesai', 'dibatalkan'])) {
            return back()->with('error', 'Pesanan tidak dapat dibatalkan pada tahap ini.');
        }

        DB::transaction(function () use ($order) {
            // kembalikan stok produk
            foreach ($order->items as $item) {
                if ($item->product) {
                    $item->product->increment('stock', $item->quantity);
                }
            }

            $order->order_status = 'dibatalkan';
            $order->save();
        });

        return redirect()->route('customer.orders.index')->with('success', 'Pesanan berhasil dibatalkan.');
    }

    /**
     * Store feedback for an order (customer). Optional — gunakan jika ingin menempelkan feedback ke show.
     * Validates rating (1-5) and message. Assumes `feedback` table/model exists.
     */
    public function storeFeedback(Request $request, Order $order)
    {
        if ($order->customer_id !== auth()->id()) {
            abort(403);
        }

        // Hanya boleh memberi feedback jika status selesai
        if ($order->order_status !== 'selesai') {
            return back()->with('error', 'Feedback hanya dapat diberikan setelah pesanan selesai.');
        }

        $data = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'message' => 'required|string|max:2000',
        ]);

        // Jika sudah submit feedback untuk order, update saja
        $feedback = $order->feedback()->first();
        if ($feedback) {
            $feedback->update([
                'rating' => $data['rating'],
                'message' => $data['message'],
            ]);
        } else {
            Feedback::create([
                'order_id'    => $order->id,
                'product_id'  => $order->items->first()?->product_id,
                'customer_id' => auth()->id(),
                'vendor_id'   => $order->vendor_id,
                'rating'      => $data['rating'],
                'message'     => $data['message'],
            ]);
        }

        return back()->with('success', 'Terima kasih atas feedback Anda.');
    }
}
