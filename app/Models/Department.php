<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable = [
        'name',
        'email',
        'website',
        'description',
        'address',
        'phone',
        'logo',
        'faculty_id'
    ];
}

