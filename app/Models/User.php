<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, \Laravel\Sanctum\HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'google_id',
        'avatar',
        'preferred_study_start',
        'preferred_study_end',
        'daily_study_hours',
        'xp',
        'streak_days',
        'last_active_at',
        'badges',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'badges' => 'array',
            'last_active_at' => 'datetime',
        ];
    }

    /* --- RELATIONSHIPS --- */

    public function subjects()
    {
        return $this->hasMany(Subject::class);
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

    public function goals()
    {
        return $this->hasMany(Goal::class);
    }

    public function customNotifications()
    {
        return $this->hasMany(CustomNotification::class);
    }

    public function attendance()
    {
        return $this->hasMany(Attendance::class);
    }

    public function chatMessages()
    {
        return $this->hasMany(ChatMessage::class);
    }

    public function studyGroups()
    {
        return $this->belongsToMany(StudyGroup::class, 'group_members', 'user_id', 'group_id')->withPivot('role')->withTimestamps();
    }

    public function createdGroups()
    {
        return $this->hasMany(StudyGroup::class, 'created_by');
    }

    public function performancePredictions()
    {
        return $this->hasMany(PerformancePrediction::class);
    }

    public function habitAnalyses()
    {
        return $this->hasMany(HabitAnalysis::class);
    }

    public function aiLogs()
    {
        return $this->hasMany(AILog::class);
    }

    /* --- HELPERS --- */

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isStudent(): bool
    {
        return $this->role === 'student';
    }
}
