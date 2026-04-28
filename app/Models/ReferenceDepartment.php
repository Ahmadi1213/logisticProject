<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReferenceDepartment extends Model
{
    protected $table = 'reference_departments';

    // Specify the fillable attributes
    protected $fillable = ['name', 'number', 'address', 'description','user_id'];
}
