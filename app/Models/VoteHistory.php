<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VoteHistory extends Model
{
    protected $table = 'votes_history';

    protected $fillable = [
        'vote_id',
        'user_id',
        'election_id',
        'candidate_id',
        'position_id',
        'voted_at',
        'archived_at',
    ];

    protected $casts = [
        'voted_at' => 'datetime',
        'archived_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function election()
    {
        return $this->belongsTo(Election::class);
    }

    public function candidate()
    {
        return $this->belongsTo(Candidate::class);
    }

    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    // Since we only store student_id in the archive (for privacy/audit), 
    // we can add a helper to get it from the voter_profile
    public function getStudentIdAttribute()
    {
        return $this->user->voterProfile->student_id ?? 'N/A';
    }
}
