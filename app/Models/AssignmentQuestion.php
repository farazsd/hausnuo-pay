<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssignmentQuestion extends Model
{
    protected $fillable = ['question', 'description', 'type', 'options', 'is_required', 'order'];

    protected $casts = [
        'options' => 'array',
        'is_required' => 'boolean',
    ];
}
