<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimetableSlot extends Model
{
    protected $fillable = [
        'user_id',
        'subject_id',
        'title',
        'start_time',
        'end_time',
        'date',
        'slot_type',
        'is_ai_generated',
        'is_completed',
        'rescheduled_from',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'date' => 'date',
        'is_ai_generated' => 'boolean',
        'is_completed' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function rescheduledFrom()
    {
        return $this->belongsTo(TimetableSlot::class, 'rescheduled_from');
    }

    public function rescheduledTo()
    {
        return $this->hasOne(TimetableSlot::class, 'rescheduled_from');
    }
}
