<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\HomeworkCompletion;

class Homework extends Model
{
    protected $table = 'homework';

    protected $fillable = [
        'grade',
        'subject',
        'title',
        'description',
        'due_date',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];

    public function completions()
    {
        return $this->hasMany(HomeworkCompletion::class);
    }
}
