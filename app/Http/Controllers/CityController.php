<?php

namespace App\Http\Controllers;

use App\Models\City;

class CityController extends Controller
{
    public function list()
    {
        return City::select('id', 'name')->orderBy('name')->get();
    }
}
