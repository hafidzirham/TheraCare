<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class VendorApplicationController extends Controller
{
    public function create()
    {
        $user = auth()->user();

        // Jika sudah pernah daftar
        if ($user->vendor_status !== 'pending') {
            return back()->with('info', 'Anda sudah mengajukan sebagai vendor sebelumnya.');
        }

        return view('customer.profile.apply', compact('user'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'vendor_store_name' => 'required|string|max:255',
            'vendor_description' => 'required|string|max:1000',
            'vendor_document'    => 'nullable|mimes:pdf,jpg,jpeg,png|max:2048'
        ]);

        $user = auth()->user();

        $data = [
            'vendor_store_name'  => $request->vendor_store_name,
            'vendor_description' => $request->vendor_description,
            'vendor_status'      => 'pending',
        ];

        if ($request->hasFile('vendor_document')) {
            $path = $request->vendor_document->store('vendor_docs', 'public');
            $data['vendor_document'] = $path;
        }

        $user->update($data);

        return redirect()->route('customer.profile')
            ->with('success', 'Pengajuan vendor berhasil dikirim! Tunggu persetujuan admin.');
    }

}
