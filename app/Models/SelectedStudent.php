<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SelectedStudent extends Model
{
    protected $fillable = ['image', 'name', 'fathers_name', 'location_name', 'selected_for', 'status'];
}
