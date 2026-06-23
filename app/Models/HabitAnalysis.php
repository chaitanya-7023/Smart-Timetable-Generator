<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HabitAnalysis extends Model
{
    protected $table = 'habit_analyses';

    protected $fillable = [
        'user_id',
        'analysis_data_json',
        'productivity_patterns_json',
        'suggestions_json',
        'analysed_at',
    ];

    protected $casts = [
        'analysis_data_json' => 'array',
        'productivity_patterns_json' => 'array',
        'suggestions_json' => 'array',
        'analysed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
