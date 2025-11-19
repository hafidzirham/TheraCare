<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $obat = Category::create(['name' => 'Obat']);
        Category::create(['name' => 'Alat Kesehatan']);
        Category::create(['name' => 'Perawatan Rumah']);
        Category::create(['name' => 'Ibu & Anak']);
        
        Category::create(['name' => 'Obat Keras', 'parent_id' => $obat->id]);
        Category::create(['name' => 'Obat Bebas', 'parent_id' => $obat->id]);
        Category::create(['name' => 'Obat Bebas Terbatas', 'parent_id' => $obat->id]);
    }
}
