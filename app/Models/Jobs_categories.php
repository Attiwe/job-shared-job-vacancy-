<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
 

class Jobs_categories extends Model
{
    use HasUuids   ;
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'name',
        'status',
    ];
    public function jobVacancies()
    {
        return $this->hasMany(Job_vacancy::class, 'job_category_id');
    }

    // protected $dates = ['deleted_at']; // SoftDeletes
    // protected function casts(): array
    // {
    //     return [
           
    //         'deleted_at' => 'datetime',
    //     ];
    // } 
}