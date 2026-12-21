<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'phone',
        'location', 
        'description',
        'image1',
        'image2',
        'image3',
        'amount',
        'price',
        'payment_method',
        'trx_id',
        'status',
    ];

    // Post belongs to User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Post belongs to Category
    public function category()
    {
        return $this->belongsTo(\App\Models\Category::class);
    }
}