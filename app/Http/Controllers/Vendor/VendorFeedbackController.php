<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\Request;

class VendorFeedbackController extends Controller
{
    public function index(Request $request)
    {
        $query = Feedback::where('vendor_id', auth()->id())
            ->with('customer', 'order');

        /**
         * ======================
         * SEARCH
         * ======================
         */
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function($q) use ($search) {
                $q->whereHas('customer', fn($q2) => 
                    $q2->where('name', 'like', "%$search%")
                )
                ->orWhereHas('order', fn($q3) => 
                    $q3->where('ID_Order', 'like', "%$search%")
                );
            });
        }

        /**
         * ======================
         * FILTER RATING
         * ======================
         */
        if ($request->filled('rating')) {
            $query->where('rating', $request->rating);
        }


        /**
         * ======================
         * SORTING
         * ======================
         */
        $sort_by  = $request->get('sort_by', 'created_at');
        $sort_dir = $request->get('sort_dir', 'desc');

        // Sort customer name
        if ($sort_by === 'customer') {
            $query->join('users', 'users.id', '=', 'feedback.customer_id')
                  ->select('feedback.*')
                  ->orderBy('users.name', $sort_dir);
        }

        // Sort order ID
        elseif ($sort_by === 'order') {
            $query->join('orders', 'orders.id', '=', 'feedback.order_id')
                  ->select('feedback.*')
                  ->orderBy('orders.ID_Order', $sort_dir);
        }

        // Sort based on feedback table fields
        else {
            $query->orderBy($sort_by, $sort_dir);
        }


        /**
         * ======================
         * PAGINATION
         * ======================
         */
        $feedbacks = $query->paginate(10)->withQueryString();

        return view('vendor.feedbacks.index', compact('feedbacks'));
    }


    /**
     * ======================
     * VENDOR REPLY
     * ======================
     */
    public function reply(Request $request, Feedback $feedback)
    {
        $request->validate([
            'vendor_reply' => 'required|string|max:1000'
        ]);

        // Cek vendor benar
        if ($feedback->vendor_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        $feedback->update([
            'vendor_reply' => $request->vendor_reply
        ]);

        return back()->with('success', 'Balasan berhasil disimpan.');
    }


    /**
     * ======================
     * SHOW DETAIL
     * ======================
     */
    public function show(Feedback $feedback)
    {
        if ($feedback->vendor_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        return view('vendor.feedbacks.show', compact('feedback'));
    }
}
