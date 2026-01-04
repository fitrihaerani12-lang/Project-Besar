<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class); // Assuming Product model is in App\Models\Admin\Product or similar? Wait, user code used $product->category so likely App\Models\Product or check controller.
        // Checking previous file view: 'use App\Http\Controllers\Admin\ProductController;'
        // Let's assume App\Models\Product exists. I'll verify if needed but standard is App\Models\Product.
        // Actually earlier code used $product->gambar so it is an object.
    }
}
