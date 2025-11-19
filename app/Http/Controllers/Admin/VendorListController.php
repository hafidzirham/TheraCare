<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class VendorListController extends Controller
{
    // List semua vendor
    public function index(Request $request)
    {
        $query = User::query();

        // Hanya ambil vendor + yang pending
        $query->where(function ($q) {
            $q->where('role', 'vendor')
            ->orWhere('vendor_status', 'pending');
        });

        // SEARCH
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // FILTER STATUS
        if ($request->filled('status')) {
            $query->where('vendor_status', $request->status);
        }

        // SORTING
        $allowedSort = ['name', 'email', 'created_at'];
        $sortBy = $request->get('sort_by', 'created_at');
        $sortDir = $request->get('sort_dir', 'desc');

        if (!in_array($sortBy, $allowedSort)) {
            $sortBy = 'created_at';
        }

        if (!in_array($sortDir, ['asc', 'desc'])) {
            $sortDir = 'desc';
        }

        $query->orderBy($sortBy, $sortDir);

        $vendors = $query->paginate(10)->withQueryString();

        return view('admin.vendors', compact('vendors'));
    }


    // Approve vendor
    public function approve($id)
    {
        $vendor = User::findOrFail($id);
        $vendor->update([
            'vendor_status' => 'approved',
            'role' => 'vendor',
        ]);

        return back()->with('success', 'Vendor berhasil di-approve.');
    }

    // Reject vendor
    public function reject($id)
    {
        $vendor = User::findOrFail($id);
        $vendor->update(['vendor_status' => 'rejected']);

        return back()->with('success', 'Vendor berhasil ditolak.');
    }

    public function updateStatus(Request $request, $id)
    {
        $vendor = User::findOrFail($id);
        $request->validate([
            'vendor_status' => 'required|in:pending,approved,rejected'
        ]);

        $vendor->update(['vendor_status' => $request->vendor_status]);

        return back()->with('success', 'Status vendor berhasil diperbarui.');
    }

}
