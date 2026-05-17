<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CRLog extends Model
{
    protected $table = 'cr_logs';

    protected $fillable = [
        'cr_number',
        'status',
        'logged_at',
    ];
}
