<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomSection extends Model
{
    protected $fillable = ['key', 'content','position','section_for','status'];

    protected $casts = [
        'content' => 'array',
    ];
}
