<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'name',
        'email',
        'mobile',
        'address',
        'course_id',
        'image',
        'dob',
        'father_name',
        'mother_name',
        'adhar_number',
        'status',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function fees()
    {
        return $this->hasMany(Fee::class);
    }
}
