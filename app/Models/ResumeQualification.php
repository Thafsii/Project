<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResumeQualification extends Model
{
     protected $table = 'resume_qualification';

    protected $fillable = [
        'resume_id',
        'qualification'
    ];

    public $timestamps = false;
}
