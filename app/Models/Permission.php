<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $fillable = ['role', 'permission_name', 'is_enabled'];

    protected $casts = [
        'is_enabled' => 'boolean',
    ];
}
