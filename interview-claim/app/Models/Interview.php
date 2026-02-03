<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Interview extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_post_id',
        'hr_id',
        'candidate_user_id',
        'candidate_name',
        'candidate_email',
        'candidate_phone',
        'schedule_at',
        'mode',
        'meeting_link',
        'address',
        'status',
        'candidate_confirmed_at',
        'interview_done_at',
    ];

    /* =========================
       Relationships
    ========================= */

    // Interview belongs to a Job
    public function jobPost()
    {
        return $this->belongsTo(JobPost::class);
    }

    // HR who scheduled the interview
    public function hr()
    {
        return $this->belongsTo(User::class, 'hr_id');
    }

    // Candidate user (after claim)
    public function candidate()
    {
        return $this->belongsTo(User::class, 'candidate_user_id');
    }

    // Claim link (1 interview = 1 claim link)
    public function claimLink()
    {
        return $this->hasOne(ClaimLink::class);
    }
}
