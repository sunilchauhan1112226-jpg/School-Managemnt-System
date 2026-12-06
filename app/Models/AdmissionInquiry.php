<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdmissionInquiry extends Model
{
    protected $fillable = [
        'name',
        'grade',
        'parentsNum',
        'additional',
    ];
}
