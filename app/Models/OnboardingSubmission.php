<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OnboardingSubmission extends Model
{
    protected $fillable = ['job_application_id', 'token', 'token_expires_at', 'completed_tasks', 'completed_at'];

    protected $casts = [
        'completed_tasks' => 'array',
        'token_expires_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function jobApplication(): BelongsTo
    {
        return $this->belongsTo(JobApplication::class);
    }
}