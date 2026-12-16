<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssignmentSubmission extends Model
{
    protected $fillable = ['job_application_id', 'token', 'token_expires_at', 'submitted_at', 'answers'];

    protected $casts = [
        'answers' => 'array',
        'token_expires_at' => 'datetime',
        'submitted_at' => 'datetime',
    ];

    public function jobApplication(): BelongsTo
    {
        return $this->belongsTo(JobApplication::class);
    }

    public function assignmentSubmission()
{
    return $this->hasOne(AssignmentSubmission::class);
}
}