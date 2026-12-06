<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Accountreq extends Model
{
    protected $table = 'accountreq';   // was 'accountrequest' — BUG FIX

    protected $fillable = [
        'FirstName',
        'LastName',
        'studentId',
        'grade',
        'email',
        'status',
        'approved_at',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
    ];
}
