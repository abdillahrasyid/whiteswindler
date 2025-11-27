<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Webinar extends Model
{
    protected $fillable = ['title', 'slug', 'banner_image', 'description', 'scheduled_at', 'registration_link', 'is_live'];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'is_live' => 'boolean',
    ];
}
