<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerformancePrediction extends Model
{
    protected $table = 'performance_predictions';

    protected $fillable = [
        'user_id',
        'subject_id',
        'predicted_score',
        'confidence_level',
        'factors_json',
        'predicted_at',
    ];

    protected $casts = [
        'predicted_score' => 'float',
        'confidence_level' => 'float',
        'factors_json' => 'array',
        'predicted_at' => 'datetime',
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
