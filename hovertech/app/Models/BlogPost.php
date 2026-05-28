<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogPost extends Model
{
    protected $fillable = ['title', 'excerpt', 'image', 'published_at', 'sort_order', 'is_active'];

    protected $casts = [
        'published_at' => 'date',
        'is_active' => 'boolean',
    ];
}
