<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resume extends Model
{
    protected $table = 'resumes';

    protected $fillable = [
        'email',    // just the column name
        'file_path',
        'text',
        'user_id',
    ];
    public function user()
{
    return $this->belongsTo(User::class);
}


    public $timestamps = false;
}
