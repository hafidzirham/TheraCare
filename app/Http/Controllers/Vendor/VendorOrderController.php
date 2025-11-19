<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Mail\OrderReceiptMail;
use Illuminate\Support\Facades\Mail;


class VendorOrderController extends Controller
{
    public function index(Request $request)
    {
        $vendorId = auth()->id();

        $sortBy = $request->get('sort', 'created_at');
        $sortDir = $request->get('order', 'desc');

        $allowedSorts = ['created_at', 'order_status', 'customer', 'product'];
        if (!in_array($sortBy, $allowedSorts)) {
            $sortBy = 'created_at';
        }

        $orders = Order::query()
            ->where('orders.vendor_id', $vendorId)
            ->with(['customer', 'items.product'])

            // Search
            ->when($request->search, function ($q) use ($request) {
                $q->where(function ($x) use ($request) {
                    $x->where('orders.order_code', 'like', "%{$request->search}%")
                      ->orWhereHas('customer', function ($c) use ($request) {
                          $c->where('name', 'like', "%{$request->search}%");
                      });
                });
            })

            // Filter by status
            ->when($request->status, function ($q) use ($request) {
                $q->where('orders.order_status', $request->status);
            })

            // Prioritas order tertunda paling atas
            ->orderByRaw("CASE WHEN orders.order_status = 'tertunda' THEN 0 ELSE 1 END");

        // Sorting
        if ($sortBy === 'customer') {
            $orders->leftJoin('users as u', 'u.id', '=', 'orders.customer_id')
                ->orderBy('u.name', $sortDir)
                ->select('orders.*');
        }

        elseif ($sortBy === 'product') {
            $orders->leftJoin('order_items as oi', 'oi.order_id', '=', 'orders.id')
                ->leftJoin('products as p', 'p.id', '=', 'oi.product_id')
                ->orderBy('p.name', $sortDir)
                ->select('orders.*');
        }

        elseif ($sortBy === 'order_status') {
            $orders->orderBy('orders.order_status', $sortDir);
        }

        else {
            $orders->orderBy('orders.created_at', $sortDir);
        }

        $orders = $orders->paginate(10)->appends($request->query());

        return view('vendor.orders.index', compact('orders'));
    }


    // Tampilkan detail order
    public function show(Order $order)
    {
        $order->load('customer', 'items.product');
        return view('vendor.orders.show', compact('order'));
    }


    // Update status + Kirim Email Jika Selesai
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:tertunda,menunggu_pembayaran,diproses,dalam_perjalanan,selesai,dibatalkan',
        ]);

        $oldStatus = $order->order_status;

        $order->order_status = $request->status;
        $order->save();

        // === KIRIM EMAIL JIKA STATUS MENJADI SELESAI ===
        if ($request->status === 'selesai' && $oldStatus !== 'selesai') {
            try {
                Mail::to($order->customer->email)
                    ->send(new OrderReceiptMail($order));
            } catch (\Exception $e) {
                // Jangan error — hanya log jika perlu
                \Log::error("Gagal mengirim email nota: " . $e->getMessage());
            }
        }

        return redirect()->route('vendor.orders.index')
            ->with('success', 'Status order berhasil diubah.');
    }
}
