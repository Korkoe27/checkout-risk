<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUlids;

class Reports extends Model
{
    use HasFactory, HasUlids;
    protected $table = 'reports';

    protected $fillable = [
        
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
