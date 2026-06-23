<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PomodoroSession extends Model
{
    protected $fillable = [
        'user_id',
        'study_session_id',
        'work_minutes',
        'break_minutes',
        'completed_cycles',
    ];

    protected $casts = [
        'work_minutes' => 'integer',
        'break_minutes' => 'integer',
        'completed_cycles' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function studySession()
    {
        return $this->belongsTo(StudySession::class);
    }
}
