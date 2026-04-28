<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttachmentCategory extends Model
{
    protected $fillable = ['name','description','user_id'];
}
