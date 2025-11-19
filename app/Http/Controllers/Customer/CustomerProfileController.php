<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\City;

class CustomerProfileController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $cities = City::all();

        return view('customer.profile.index', compact('user', 'cities'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'birth_date' => 'required|date',
            'gender'     => 'required|in:male,female',
            'address'    => 'required|string',
            'city_id'    => 'required|exists:cities,id',
            'phone'      => 'required|string'
        ]);

        $user = auth()->user();
        $user->update($request->all());

        return back()->with('success', 'Profil berhasil diperbarui!');
    }
}
