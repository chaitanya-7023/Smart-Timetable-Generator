<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Subject;
use App\Models\Task;
use App\Models\Exam;
use App\Models\Goal;
use App\Models\StudySession;
use App\Models\PomodoroSession;
use App\Models\Attendance;
use App\Models\StudyGroup;
use App\Models\GroupMember;
use App\Models\ChatMessage;
use App\Models\PerformancePrediction;
use App\Models\HabitAnalysis;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Student User
        $student = User::create([
            'name' => 'Alex Mercer',
            'email' => 'student@example.com',
            'password' => Hash::make('password'),
            'role' => 'student',
            'avatar' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=256',
            'preferred_study_start' => '09:00:00',
            'preferred_study_end' => '21:00:00',
            'daily_study_hours' => 5,
            'xp' => 340,
            'streak_days' => 5,
            'last_active_at' => Carbon::now(),
            'badges' => ['7-Day Warrior', 'Early Bird'],
            'email_verified_at' => Carbon::now(),
        ]);

        // 2. Seed Admin User
        $admin = User::create([
            'name' => 'Professor Oak',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'avatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&q=80&w=256',
            'email_verified_at' => Carbon::now(),
        ]);

        // 3. Seed Subjects for Student
        $maths = Subject::create([
            'user_id' => $student->id,
            'name' => 'Advanced Calculus',
            'difficulty' => 5,
            'color_hex' => '#4F6EF7', // Indigo
            'exam_date' => Carbon::now()->addDays(12),
            'target_hours' => 15,
        ]);

        $cs = Subject::create([
            'user_id' => $student->id,
            'name' => 'Data Structures & Algorithms',
            'difficulty' => 4,
            'color_hex' => '#10B981', // Emerald green
            'exam_date' => Carbon::now()->addDays(20),
            'target_hours' => 12,
        ]);

        $physics = Subject::create([
            'user_id' => $student->id,
            'name' => 'Quantum Physics',
            'difficulty' => 4,
            'color_hex' => '#EF4444', // Red
            'exam_date' => Carbon::now()->addDays(8),
            'target_hours' => 10,
        ]);

        $english = Subject::create([
            'user_id' => $student->id,
            'name' => 'Technical English',
            'difficulty' => 2,
            'color_hex' => '#F59E0B', // Amber
            'exam_date' => Carbon::now()->addDays(25),
            'target_hours' => 6,
        ]);

        // 4. Seed Tasks
        Task::create([
            'user_id' => $student->id,
            'subject_id' => $maths->id,
            'title' => 'Complete Integration Assignment',
            'description' => 'Exercises 14.2 to 14.9 on Double Integrals.',
            'due_date' => Carbon::now()->addDays(4),
            'priority' => 'high',
            'status' => 'in_progress',
        ]);

        Task::create([
            'user_id' => $student->id,
            'subject_id' => $cs->id,
            'title' => 'Implement Red-Black Tree',
            'description' => 'Write a self-balancing tree implementation in C++.',
            'due_date' => Carbon::now()->addDays(7),
            'priority' => 'high',
            'status' => 'pending',
        ]);

        Task::create([
            'user_id' => $student->id,
            'subject_id' => $physics->id,
            'title' => 'Read Chapter 4 on Wave Mechanics',
            'description' => 'Take down formulas and notes on Schrodinger\'s equation.',
            'due_date' => Carbon::now()->addDays(2),
            'priority' => 'medium',
            'status' => 'completed',
            'ai_slotted' => true,
        ]);

        Task::create([
            'user_id' => $student->id,
            'subject_id' => $english->id,
            'title' => 'Draft Technical Essay',
            'description' => 'A 500-word piece explaining cloud computing.',
            'due_date' => Carbon::now()->addDays(15),
            'priority' => 'low',
            'status' => 'pending',
        ]);

        // 5. Seed Exams
        Exam::create([
            'user_id' => $student->id,
            'subject_id' => $physics->id,
            'name' => 'Quantum Mechanics Midterms',
            'exam_date' => Carbon::now()->addDays(8),
            'exam_time' => '10:00:00',
            'venue' => 'Science Hall B',
            'preparation_percentage' => 60,
        ]);

        Exam::create([
            'user_id' => $student->id,
            'subject_id' => $maths->id,
            'name' => 'Calculus II Final Exam',
            'exam_date' => Carbon::now()->addDays(12),
            'exam_time' => '14:00:00',
            'venue' => 'Mathematics Block Room 405',
            'preparation_percentage' => 45,
        ]);

        // 6. Seed Goals
        Goal::create([
            'user_id' => $student->id,
            'title' => 'Complete Calculus Syllabus revision',
            'type' => 'weekly',
            'target_hours' => 10,
            'achieved_hours' => 7,
            'deadline' => Carbon::now()->endOfWeek(),
            'status' => 'active',
            'ai_predicted_success_rate' => 0.85,
        ]);

        Goal::create([
            'user_id' => $student->id,
            'title' => 'Maintain >4 study hours daily',
            'type' => 'monthly',
            'target_hours' => 120,
            'achieved_hours' => 85,
            'deadline' => Carbon::now()->endOfMonth(),
            'status' => 'active',
            'ai_predicted_success_rate' => 0.92,
        ]);

        // 7. Seed Historic Study Sessions & Pomodoro
        // Days 1-5 (Historical productivity data for charts)
        $sessionDays = [5, 4, 3, 2, 1];
        foreach ($sessionDays as $dayAgo) {
            $date = Carbon::now()->subDays($dayAgo)->setTime(10, 0);

            // CS session (Pomodoro)
            $sess1 = StudySession::create([
                'user_id' => $student->id,
                'subject_id' => $cs->id,
                'started_at' => $date,
                'ended_at' => $date->copy()->addMinutes(60),
                'duration_minutes' => 60,
                'session_type' => 'pomodoro',
                'productivity_score' => 4, // out of 5
            ]);

            PomodoroSession::create([
                'user_id' => $student->id,
                'study_session_id' => $sess1->id,
                'work_minutes' => 25,
                'break_minutes' => 5,
                'completed_cycles' => 2,
            ]);

            // Math session (Free study)
            $date2 = $date->copy()->setTime(15, 30);
            StudySession::create([
                'user_id' => $student->id,
                'subject_id' => $maths->id,
                'started_at' => $date2,
                'ended_at' => $date2->copy()->addMinutes(90),
                'duration_minutes' => 90,
                'session_type' => 'free',
                'productivity_score' => 5,
            ]);
        }

        // 8. Seed Attendance
        $attendanceDays = [1, 2, 3, 4, 5];
        foreach ($attendanceDays as $dayAgo) {
            $date = Carbon::now()->subDays($dayAgo);
            Attendance::create([
                'user_id' => $student->id,
                'subject_id' => $maths->id,
                'date' => $date,
                'status' => 'present',
            ]);

            Attendance::create([
                'user_id' => $student->id,
                'subject_id' => $cs->id,
                'date' => $date,
                'status' => $dayAgo == 3 ? 'absent' : 'present',
            ]);

            Attendance::create([
                'user_id' => $student->id,
                'subject_id' => $physics->id,
                'date' => $date,
                'status' => 'present',
            ]);
        }

        // 9. Seed Study Group
        $group = StudyGroup::create([
            'name' => 'Elite Calculus Masters',
            'created_by' => $student->id,
            'invite_code' => 'MATH-ELITE-77',
        ]);

        GroupMember::create([
            'group_id' => $group->id,
            'user_id' => $student->id,
            'role' => 'admin',
        ]);

        // Mock group member
        $peerUser = User::create([
            'name' => 'Jane Watson',
            'email' => 'jane@example.com',
            'password' => Hash::make('password'),
            'role' => 'student',
            'avatar' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&q=80&w=256',
            'email_verified_at' => Carbon::now(),
        ]);

        GroupMember::create([
            'group_id' => $group->id,
            'user_id' => $peerUser->id,
            'role' => 'member',
        ]);

        // 10. Seed Chat History
        ChatMessage::create([
            'user_id' => $student->id,
            'role' => 'user',
            'message' => 'Hey, I have my Calculus final exam in 12 days. How should I allocate my revision hours?',
        ]);

        ChatMessage::create([
            'user_id' => $student->id,
            'role' => 'assistant',
            'message' => 'Hello Alex! Based on your 12-day countdown for Advanced Calculus (Difficulty 5/5), I suggest devoting 1.5 to 2 hours daily to revision. Focus on Double Integrals first since you have an active task for it. Let\'s make sure we schedule some active practice sessions on your calendar!',
        ]);

        // 11. Performance Predictions
        PerformancePrediction::create([
            'user_id' => $student->id,
            'subject_id' => $maths->id,
            'predicted_score' => 84.50,
            'confidence_level' => 85.00,
            'factors_json' => [
                'completion_rate' => 'Calculus integration tasks completed on time',
                'target_hours_vs_completed' => 'Achieved 7 out of 15 targeted study hours',
                'recommendation' => 'Increase revision frequency of fundamental calculus theorems in the next 5 days.',
            ],
            'predicted_at' => Carbon::now(),
        ]);

        // 12. Habit Analysis
        HabitAnalysis::create([
            'user_id' => $student->id,
            'analysis_data_json' => [
                'total_study_minutes' => 750,
                'session_count' => 10,
                'streak' => 5,
            ],
            'productivity_patterns_json' => [
                'peak_hours' => '15:30 - 17:00 (Afternoon Focus)',
                'most_productive_day' => 'Tuesday',
                'average_productivity_score' => 4.5,
            ],
            'suggestions_json' => [
                'Double down on your afternoon study slot (15:30) where your focus is scored at 5/5.',
                'Ensure to take a 5-minute break every 25 minutes during CS coding sessions to maintain brain clarity.',
            ],
            'analysed_at' => Carbon::now(),
        ]);
    }
}
