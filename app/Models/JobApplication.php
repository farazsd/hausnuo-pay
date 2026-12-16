<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_opening_id',
        'name',
        'email',
        'phone',
        'resume_path',
        'photo_path',
        'qualification',
        'current_ctc',
        'expected_ctc',
        'has_two_wheeler',
        'has_driving_license',
        'cover_letter',
        'status',
    ];

    protected $casts = [
        'has_two_wheeler' => 'boolean',
        'has_driving_license' => 'boolean',
    ];

    /**
     * Job application belongs to a job opening.
     */
    public function jobOpening(): BelongsTo
    {
        return $this->belongsTo(JobOpening::class);
    }

    public function assignmentSubmission()
    {
        return $this->hasOne(AssignmentSubmission::class);
    }

    public function onboardingSubmission()
{
    return $this->hasOne(OnboardingSubmission::class);
}
}