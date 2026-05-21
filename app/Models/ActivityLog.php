<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $fillable = [
        'user_id',
        'performer_id',
        'performer_name',
        'user_name',
        'user_email',
        'student_id',
        'course',
        'year_level',
        'section',
        'action',
        'description'
    ];

    public $timestamps = false; // Using database NOW() via trigger
}
