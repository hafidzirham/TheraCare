<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;
    
    // protected $primaryKey = 'ID_User';

    // public function getRouteKeyName()
    // {
    //     return 'ID_User';
    // }

    protected $fillable = [
        'name', 'email', 'password', 'birth_date', 'gender',
        'address', 'city_id', 'phone', 'role', 'vendor_status','vendor_description', 'vendor_document',
    ];

    protected $hidden = ['password'];

    public function city()
    {
        return $this->belongsTo(City::class)
                    ->withDefault(['name' => '-']);
    }

    // Customer: Cart
    public function cart()
    {
        return $this->hasOne(Cart::class);
    }

    // Vendor: Products
    public function products()
    {
        return $this->hasMany(Product::class, 'vendor_id');
    }

    // Orders (customer)
    public function orders()
    {
        return $this->hasMany(Order::class, 'customer_id');
    }
}
