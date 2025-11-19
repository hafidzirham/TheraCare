<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'vendor_id',
        'order_code',
        'order_date',
        'payment_method',
        'total_price',
        'order_status',
        'receiver_name',
        'receiver_phone',
        'receiver_address',
        'receiver_city_id',
    ];

    // timestamps exist in migration -> enable default timestamps
    public $timestamps = true;

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }


    public function vendor()
    {
        return $this->belongsTo(User::class, 'vendor_id');
    }

    public function city()
    {
        return $this->belongsTo(City::class, 'receiver_city_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
    public function feedback()
    {
        return $this->hasOne(Feedback::class);
    }

}
