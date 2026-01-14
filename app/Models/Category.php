<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{

    // Category → many Subcategories
    public function subcategories()
    {
        return $this->hasMany(SubCategory::class, 'category_id');
    }

    // Category → many Trips (direct trips)
    public function trips()
    {
        return $this->hasMany(Trips::class, 'category_id')
                    ->whereNull('subcategory_id');
    }

    // Category → all trips (direct + via subcategories)
    public function allTrips()
    {
        return $this->hasMany(Trips::class, 'category_id');
    }
}
