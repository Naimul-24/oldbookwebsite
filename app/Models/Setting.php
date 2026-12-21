<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'site_name',
        'favicon',
        'logo',
        'payment_active',
        'footer_text',
        'contact_email',
        'contact_phone',
        'contact_location',
    ];
}