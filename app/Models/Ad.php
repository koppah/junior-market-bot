<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ad extends Model
{
    protected $fillable = [
        'title', 'description', 'price', 'category', 'seller_name',
        'seller_phone', 'source', 'status', 'admin_note', 'facebook_post_id',
    ];

    protected $casts = ['price' => 'decimal:2'];
}
