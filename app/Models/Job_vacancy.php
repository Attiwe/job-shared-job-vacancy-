<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Companies;
use App\Models\Jobs_categories;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Job_vacancy extends Model
{
    use SoftDeletes , HasUuids , HasFactory;
    protected $keyType = 'string';
    public $incrementing = false;
    protected $fillable = [
        'title',
        'description',
        'location',
        'salary',
        'type',
        'company_id',
        'job_category_id',
        'viewsCount',
    ];

     
    public function company()
    {
        return $this->belongsTo(Companies::class,'company_id');
    }

    public function job_category()
    {
        return $this->belongsTo(Jobs_categories::class);
    }

    public function job_applications()
    {
        return $this->hasMany(Jobs_application::class);
    }
    
    

    protected function casts(): array
    {
        return [
           'deleted_at' => 'datetime',
            ];
    }
}