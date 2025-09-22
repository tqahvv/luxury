<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory, Notifiable;
    protected $fillable = ['name', 'slug', 'category_id', 'description', 'price', 'stock', 'status'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function firstImage()
    {
        return $this->hasOne(ProductImage::class)->orderBy('id', 'ASC');
    }

    public function getImageUrlAttribute()
    {
        $file = $this->firstImage?->image;
        $path = $file
            ? 'storage/' . $file
            : 'storage/uploads/products/product-default.jpg';

        return asset($path);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
