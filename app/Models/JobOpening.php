<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JobOpening extends Model
{
    protected $fillable = ['title', 'department', 'designation', 'state','district','description','is_active'];
    protected $casts = ['is_active' => 'boolean'];
    /**
     * A job opening has many applications.
     */
    public function applications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }
}
