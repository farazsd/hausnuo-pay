<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    protected $fillable = ['name', 'status', 'category', 'city', 'location','highlight', 'features'];
    protected $casts = ['features' => 'array'];
}