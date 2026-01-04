<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Product extends Model
{
  use HasFactory;

  protected $fillable = [
    'category_id',
    'nama',
    'deskripsi',
    'harga',
    'stok',
    'gambar',
    'sku',
    'discount_price',
    'weight',
    'status',
    'tags',
    'sold_count',
  ];

  protected $casts = [
    'discount_price' => 'decimal:2',
    'harga' => 'decimal:2',
  ];

  public function category()
  {
    return $this->belongsTo(Category::class);
  }

  public function images()
  {
    return $this->hasMany(ProductImage::class)->orderBy('order');
  }

  public function primaryImage()
  {
    return $this->hasOne(ProductImage::class)->where('is_primary', true);
  }

  public function getPriceAttribute($value)
  {
    return $this->discount_price ?? $this->harga;
  }

  public function isLowStock()
  {
    return $this->stok <= 5;
  }

  public function isOutOfStock()
  {
    return $this->stok <= 0;
  }
}
