<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Goal extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'type',
        'target_hours',
        'achieved_hours',
        'deadline',
        'status',
        'ai_predicted_success_rate',
    ];

    protected $casts = [
        'target_hours' => 'integer',
        'achieved_hours' => 'integer',
        'deadline' => 'date',
        'ai_predicted_success_rate' => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
