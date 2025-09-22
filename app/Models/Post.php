<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = ['image', 'title', 'description', 'content'];

    public function getImageAttribute()
    {
        $file = $this->firstImage?->image;
        $path = $file
            ? 'storage/' . $file
            : 'storage/uploads/posts/post-1.jpg';

        return asset($path);
    }
}
