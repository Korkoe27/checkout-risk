<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;

class Scan extends Model
{
    use HasUlids;
    protected $table = 'scans';
}
