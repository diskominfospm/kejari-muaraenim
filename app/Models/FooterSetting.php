<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FooterSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_name',
        'address',
        'phone',
        'email',
        'quick_links',
        'social_links',
    ];

    protected $casts = [
        'quick_links' => 'array',
        'social_links' => 'array',
    ];
}
