<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamQuestion extends Model
{
    protected $fillable = ['question', 'options', 'correct_answer'];
    protected $casts = ['options' => 'array']; // JSON to array
}
