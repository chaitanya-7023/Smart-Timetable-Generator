<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudyGroup extends Model
{
    protected $table = 'study_groups';

    protected $fillable = [
        'name',
        'created_by',
        'invite_code',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function members()
    {
        return $this->belongsToMany(User::class, 'group_members', 'group_id', 'user_id')->withPivot('role')->withTimestamps();
    }

    public function groupSchedules()
    {
        return $this->hasMany(GroupSchedule::class, 'group_id');
    }
}
