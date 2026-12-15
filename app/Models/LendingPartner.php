<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LendingPartner extends Model
{
    protected $fillable = ['name', 'badge', 'description', 'supported_products'];
    protected $casts = ['supported_products' => 'array'];
}
