<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'correct',
        'total_questions',
        'answers',
        'evaluation',
        'status'
    ];

    protected $casts = [
        'answers' => 'array',
        'evaluation' => 'array',
    ];

    // Add this relationship
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
