<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    protected $fillable = [
        'user_id',
        'subject_id',
        'name',
        'exam_date',
        'exam_time',
        'venue',
        'preparation_percentage',
    ];

    protected $casts = [
        'exam_date' => 'date',
        'preparation_percentage' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
}
