<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'type',
        'parent_id'
    ];

    // Auto Slug Generate
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($category) {
            $category->slug = Str::slug($category->name);
        });
    }

    // Main → Sub relation
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    // Sub → Main relation
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }
}