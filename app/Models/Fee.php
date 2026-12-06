<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fee extends Model
{
    protected $fillable = ['student_id', 'title', 'amount', 'due_date', 'is_paid'];

    protected $casts = [
        'due_date' => 'date',
        'is_paid' => 'boolean',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
