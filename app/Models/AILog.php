<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AILog extends Model
{
    protected $table = 'ai_logs';

    protected $fillable = [
        'user_id',
        'provider',
        'model',
        'prompt',
        'response',
        'tokens_used',
        'cost_estimate',
        'is_success',
        'error_message',
    ];

    protected $casts = [
        'tokens_used' => 'integer',
        'cost_estimate' => 'float',
        'is_success' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
