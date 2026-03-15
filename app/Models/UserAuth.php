<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
//table for authentication


class UserAuth extends Authenticatable
{
    // Has factory, Notifiable;
    protected $table = 'user_auth';

    protected $fillable = [
        'user_id',
        'email',
        'is_active',
        'password',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
