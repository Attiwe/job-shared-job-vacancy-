<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Job_vacancy;
use App\Models\User;
use App\Models\Jobs_application;

class Companies extends Model
{
    use SoftDeletes, HasUuids, HasFactory;
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'name',
        'website',
        'email',
        'industry',
        'address',
        'owner_id',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class);
    }

    public function job_vacancy()
    {
        return $this->hasMany(Job_vacancy::class,'company_id' );
    }


    // Not found relation  between companies and job_applications 
    public function job_applications()
    {
        return $this->hasManyThrough(Jobs_application::class , Job_vacancy::class , 'company_id' ,'job_vacancy_id', 'id' , 'id' );
    }

    protected $dates = ['deleted_at']; // SoftDeletes
    protected function casts(): array
    {
        return [

            'deleted_at' => 'datetime',
        ];
    }
}