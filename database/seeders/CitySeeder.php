<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\City;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $cities = [
            "Surabaya", "Malang", "Batu", "Kediri", "Blitar", "Madiun",
            "Mojokerto", "Pasuruan", "Probolinggo",
            "Kab. Malang", "Kab. Kediri", "Kab. Blitar", "Kab. Madiun",
            "Kab. Mojokerto", "Kab. Pasuruan", "Kab. Probolinggo",
            "Sidoarjo", "Gresik", "Lamongan", "Tuban", "Bojonegoro",
            "Jombang", "Nganjuk", "Ngawi", "Magetan", "Ponoroogo",
            "Tulungagung", "Trenggalek", "Pacitan", "Banyuwangi",
            "Situbondo", "Bondowoso", "Jember", "Lumajang"
        ];

        foreach ($cities as $city) {
            City::create(['name' => $city]);
        }
    }
}
