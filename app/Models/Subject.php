<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'difficulty',
        'color_hex',
        'exam_date',
        'target_hours',
    ];

    protected $casts = [
        'difficulty' => 'integer',
        'target_hours' => 'integer',
        'exam_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function timetableSlots()
    {
        return $this->hasMany(TimetableSlot::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function exams()
    {
        return $this->hasMany(Exam::class);
    }

    public function studySessions()
    {
        return $this->hasMany(StudySession::class);
    }

    public function attendance()
    {
        return $this->hasMany(Attendance::class);
    }
}
