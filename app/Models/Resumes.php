<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Resumes extends Model
{
    use HasUuids ,SoftDeletes ,HasFactory ;

    protected $keyType = 'string';
    public $incrementing = false;
    protected $fillable = [
        'fileName',
        'fileUrl',
        'contactDetails',
        'education',
        'experience',
        'skills',
        'summary',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected $dates = ['deleted_at']; // SoftDeletes
    protected function casts(): array
    {
        return [

            'deleted_at' => 'datetime',
        ];
    }
}