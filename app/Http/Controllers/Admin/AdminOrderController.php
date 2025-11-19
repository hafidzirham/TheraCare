<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    // Tampilkan daftar order
    public function index(Request $request)
    {
        $query = Order::with(['customer', 'vendor', 'product']);

        // SEARCH
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('customer', function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%");
            })->orWhereHas('vendor', function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%");
            });
        }

        // SORT
        $sortBy = $request->get('sort_by', 'created_at');
        $sortDir = $request->get('sort_dir', 'desc');
        if (in_array($sortBy, ['created_at', 'status'])) {
            $query->orderBy($sortBy, $sortDir);
        }

        $orders = $query->paginate(10)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

        public function show(Order $order)
    {
        $order->load(['customer', 'vendor', 'items.product']);

        return view('admin.orders.show', compact('order'));
    }

    // Update order (optional)
    public function update(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|string'
        ]);

        $order->order_status = $request->status;
        $order->save();

        return redirect()->back()->with('success', 'Status order berhasil diperbarui!');
    }


    // Hapus order
    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('admin.orders.index')->with('success', 'Order berhasil dihapus!');
    }
}
