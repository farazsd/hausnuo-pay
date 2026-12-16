<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OnboardingTask extends Model
{
    protected $fillable = ['title', 'description', 'type', 'is_required', 'order'];

    protected $casts = [
        'is_required' => 'boolean',
    ];
}