<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'user_id',
        'subject_id',
        'title',
        'description',
        'due_date',
        'priority',
        'status',
        'ai_slotted',
    ];

    protected $casts = [
        'due_date' => 'datetime',
        'ai_slotted' => 'boolean',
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
