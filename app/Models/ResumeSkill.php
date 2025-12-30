<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResumeSkill extends Model
{
     protected $table = 'resume_skills';

    protected $fillable = [
        'resume_id',
        'skill_name'
    ];

    public $timestamps = false;
}
