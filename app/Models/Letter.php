<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;


class Letter extends Model
{
    protected $fillable = [
        'title',
        'number',
        'status',
        'reference_department_id',
        'litter_number',
        'file',
        'description',
        'path',
        'type',
        'attachment_category_id',
        'second_description',
        'date',
        'user_id',
        'day',
        'month',
        'year',
        'hijri_date'
    ];

    // Relationships
    public function referenceDepartment()
    {
        return $this->belongsTo(ReferenceDepartment::class);
    }

    public function attachmentCategory()
    {
        return $this->belongsTo(AttachmentCategory::class);
    }

    public function getMaxItemNumber(){

        $query = $this->max('number');
        return $query;

            // return DB::select("SELECT number as max_num FROM letters");
         
    } 

    public function letter_index(){

        $query = $this->leftjoin('reference_departments','reference_departments.id','letters.reference_department_id')
                      ->selectRaw('letters.*, reference_departments.name as ref_department');

        return $query;
                      
    }

    public function letterDetails($id){

        $query = $this->leftjoin('reference_departments','reference_departments.id','letters.reference_department_id')
                      ->selectRaw('letters.*, reference_departments.name as ref_department')
                      ->where('letters.id',$id);

        return $query->first();
                      
    }

    
}
