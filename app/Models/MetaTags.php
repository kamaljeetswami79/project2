<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MetaTags extends Model
{
    protected $table = 'meta';

    protected $fillable = ['title','description','keywords','image'];

    protected $casts = [
        'content' => 'keywords',
    ];
}
