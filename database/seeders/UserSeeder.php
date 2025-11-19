<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@theracare.com',
            'password' => bcrypt('password'),
            'birth_date' => '1990-01-01',
            'gender' => 'male',
            'address' => 'Surabaya',
            'city_id' => 1,
            'phone' => '08123456789',
            'role' => 'admin',
            'vendor_status' => 'approved'
        ]);

        // Vendor contoh
        User::create([
            'name' => 'Toko Makmur',
            'email' => 'vendor@theracare.com',
            'password' => bcrypt('password'),
            'birth_date' => '1990-01-01',
            'gender' => 'male',
            'address' => 'Malang',
            'city_id' => 2,
            'phone' => '08987654321',
            'role' => 'vendor',
            'vendor_status' => 'approved'
        ]);

        // Customer contoh
        User::create([
            'name' => 'Hafidz',
            'email' => 'hafidzirhmmm@gmail.com',
            'password' => bcrypt('password'),
            'birth_date' => '2003-01-01',
            'gender' => 'male',
            'address' => 'Sidoarjo',
            'city_id' => 17,
            'phone' => '081111111',
            'role' => 'customer',
        ]);
    }
}
