<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VoteAuditLog extends Model
{
    protected $fillable = [
        'election_id',
        'election_title',
        'user_id',
        'student_id',
        'user_name',
        'user_email',
        'course',
        'year_level',
        'section',
        'action',
        'vote_id'
    ];

    public $timestamps = false; // Using database NOW() via trigger
}
