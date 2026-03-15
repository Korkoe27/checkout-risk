<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $table = 'permissions';

    protected $fillable = [
        'role_id',
        'resource_id',
        'can_create',
        'can_view',
        'can_update',
        'can_delete',
        'can_scan',
        'can_approve',
        'can_reject',
    ];
}
