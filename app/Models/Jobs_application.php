<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Jobs_application extends Model
{
    use HasUuids ,SoftDeletes  ,HasFactory;
    protected $keyType = 'string';
    public $incrementing = false;
    protected $fillable = [
        'status',
        'aiGenratedScore',
        'aiGeneratedFeedback',
        'user_id',
        'resume_id',
        'job_vacancy_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function resume()
    {
        return $this->belongsTo(Resumes::class);
    }

    public function job_vacancy()
    {
        return $this->belongsTo(Job_vacancy::class);
    }

    protected $dates = ['deleted_at']; // SoftDeletes
    protected function casts(): array
    {
        return [

            'deleted_at' => 'datetime',
        ];
    }
}
