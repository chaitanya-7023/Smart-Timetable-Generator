<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Subjects Table
        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->tinyInteger('difficulty')->default(3); // 1 to 5
            $table->string('color_hex', 7)->default('#4F6EF7');
            $table->date('exam_date')->nullable();
            $table->integer('target_hours')->default(10);
            $table->timestamps();
        });

        // 2. Timetable Slots Table
        Schema::create('timetable_slots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('subject_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('title');
            $table->dateTime('start_time');
            $table->dateTime('end_time');
            $table->date('date');
            $table->enum('slot_type', ['study', 'break', 'revision'])->default('study');
            $table->boolean('is_ai_generated')->default(false);
            $table->boolean('is_completed')->default(false);
            $table->foreignId('rescheduled_from')->nullable()->constrained('timetable_slots')->onDelete('set null');
            $table->timestamps();
        });

        // 3. Tasks Table
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('subject_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->dateTime('due_date')->nullable();
            $table->enum('priority', ['low', 'medium', 'high'])->default('medium');
            $table->enum('status', ['pending', 'in_progress', 'completed'])->default('pending');
            $table->boolean('ai_slotted')->default(false);
            $table->timestamps();
        });

        // 4. Exams Table
        Schema::create('exams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('subject_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->date('exam_date');
            $table->time('exam_time')->nullable();
            $table->string('venue')->nullable();
            $table->integer('preparation_percentage')->default(0);
            $table->timestamps();
        });

        // 5. Study Sessions Table
        Schema::create('study_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('subject_id')->constrained()->onDelete('cascade');
            $table->dateTime('started_at');
            $table->dateTime('ended_at')->nullable();
            $table->integer('duration_minutes')->default(0);
            $table->enum('session_type', ['pomodoro', 'free'])->default('free');
            $table->tinyInteger('productivity_score')->nullable(); // 1 to 5 or 1 to 10
            $table->timestamps();
        });

        // 6. Pomodoro Sessions Table
        Schema::create('pomodoro_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('study_session_id')->constrained()->onDelete('cascade');
            $table->integer('work_minutes')->default(25);
            $table->integer('break_minutes')->default(5);
            $table->integer('completed_cycles')->default(0);
            $table->timestamps();
        });

        // 7. Goals Table
        Schema::create('goals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->enum('type', ['weekly', 'monthly'])->default('weekly');
            $table->integer('target_hours')->default(10);
            $table->integer('achieved_hours')->default(0);
            $table->date('deadline');
            $table->enum('status', ['active', 'completed', 'failed'])->default('active');
            $table->float('ai_predicted_success_rate')->nullable();
            $table->timestamps();
        });

        // 8. Custom Notifications Table (naming it custom_notifications to avoid name collisions with Laravel defaults, but mapped cleanly)
        Schema::create('custom_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('type');
            $table->string('title');
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->dateTime('scheduled_at')->nullable();
            $table->timestamps();
        });

        // 9. Chat Messages Table
        Schema::create('chat_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('role', ['user', 'assistant'])->default('user');
            $table->text('message');
            $table->json('context_data')->nullable();
            $table->timestamps();
        });

        // 10. Attendance Table
        Schema::create('attendance', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('subject_id')->constrained()->onDelete('cascade');
            $table->date('date');
            $table->enum('status', ['present', 'absent', 'late'])->default('present');
            $table->timestamps();
        });

        // 11. Study Groups Table
        Schema::create('study_groups', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->string('invite_code')->unique();
            $table->timestamps();
        });

        // 12. Group Members Table
        Schema::create('group_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->constrained('study_groups')->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('role', ['admin', 'member'])->default('member');
            $table->timestamps();
        });

        // 13. Group Schedules Table
        Schema::create('group_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->constrained('study_groups')->onDelete('cascade');
            $table->foreignId('subject_id')->constrained()->onDelete('cascade');
            $table->dateTime('start_time');
            $table->dateTime('end_time');
            $table->date('date');
            $table->timestamps();
        });

        // 14. Performance Predictions Table
        Schema::create('performance_predictions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('subject_id')->constrained()->onDelete('cascade');
            $table->decimal('predicted_score', 5, 2)->default(0.00);
            $table->decimal('confidence_level', 5, 2)->default(0.00);
            $table->json('factors_json');
            $table->dateTime('predicted_at');
            $table->timestamps();
        });

        // 15. Habit Analyses Table
        Schema::create('habit_analyses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->json('analysis_data_json');
            $table->json('productivity_patterns_json');
            $table->json('suggestions_json');
            $table->dateTime('analysed_at');
            $table->timestamps();
        });

        // 16. AI API Logs Table (Auditing token and cost consumption)
        Schema::create('ai_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('provider');
            $table->string('model');
            $table->longText('prompt');
            $table->longText('response')->nullable();
            $table->integer('tokens_used')->default(0);
            $table->decimal('cost_estimate', 8, 6)->default(0.000000);
            $table->boolean('is_success')->default(true);
            $table->text('error_message')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_logs');
        Schema::dropIfExists('habit_analyses');
        Schema::dropIfExists('performance_predictions');
        Schema::dropIfExists('group_schedules');
        Schema::dropIfExists('group_members');
        Schema::dropIfExists('study_groups');
        Schema::dropIfExists('attendance');
        Schema::dropIfExists('chat_messages');
        Schema::dropIfExists('custom_notifications');
        Schema::dropIfExists('goals');
        Schema::dropIfExists('pomodoro_sessions');
        Schema::dropIfExists('study_sessions');
        Schema::dropIfExists('exams');
        Schema::dropIfExists('tasks');
        Schema::dropIfExists('timetable_slots');
        Schema::dropIfExists('subjects');
    }
};
