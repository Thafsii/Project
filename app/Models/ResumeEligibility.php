<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResumeEligibility extends Model
{

    protected $fillable = [
        'resume_id',
        'total_points',
        'pass_mark',
        'eligible',
        'matched_skills',
        'matched_degrees',
    ];

    protected $casts = [
        'matched_skills' => 'array',
        'matched_degrees' => 'array',
        'eligible' => 'boolean',
    ];
}
