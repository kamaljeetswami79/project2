<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TripSection extends Model
{
    protected $fillable = ['trip_id', 'key', 'content', 'position', 'status'];

    protected $casts = [
        'content' => 'array',
    ];
}
