<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'status',
    ];

    // Scope for active methods
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}