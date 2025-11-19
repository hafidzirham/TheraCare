<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendor_id',
        'category_id',
        'name',
        'description',
        'price',
        'stock',
        'image'
    ];

    public function vendor()
    {
        return $this->belongsTo(User::class, 'vendor_id', 'id')
                    ->withDefault();
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function feedback()
    {
        return $this->hasMany(Feedback::class);
    }

    // Hitung rata-rata rating
    public function getAverageRatingAttribute()
    {
        return round($this->feedback()->avg('rating') ?? 0, 1);
    }

    // Relasi order item (ubah sesuai nama tabel mu)
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'product_id', 'id');
    }

    // Hitung total terjual
    public function getSoldAttribute()
    {
        return $this->orderItems()->sum('quantity') ?? 0;
    }

}
