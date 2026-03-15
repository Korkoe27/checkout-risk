<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resource extends Model
{
    protected $table = 'resources';

    protected $fillable = [
        'name',
        'description',
    ];

    public function role()
    {
        return $this->belongsToMany(Role::class, 'permissions', 'resource_id', 'role_id')
                    ->withPivot('can_create', 'can_view', 'can_update', 'can_delete', 'can_scan', 'can_approve', 'can_reject');
    }
}
