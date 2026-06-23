<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GroupSchedule extends Model
{
    protected $table = 'group_schedules';

    protected $fillable = [
        'group_id',
        'subject_id',
        'start_time',
        'end_time',
        'date',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'date' => 'date',
    ];

    public function group()
    {
        return $this->belongsTo(StudyGroup::class, 'group_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
}
