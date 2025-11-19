<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        return view('profile.index', compact('user'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'birth_date'=>'required',
            'gender'=>'required',
            'address'=>'required',
            'city_id'=>'required',
            'phone'=>'required',
        ]);

        $user = auth()->user();
        $user->update($request->all());

        return back()->with('success','Profil berhasil diperbarui!');
    }
}
