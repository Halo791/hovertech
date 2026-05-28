<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortfolioItem extends Model
{
    protected $fillable = ['title', 'category', 'image', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];
}
