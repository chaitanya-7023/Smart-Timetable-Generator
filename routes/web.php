<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TimetableController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\StudySessionController;
use App\Http\Controllers\PomodoroController;
use App\Http\Controllers\GoalController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\GroupStudyController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ExportController;

// 1. Public Welcome Route
Route::get('/', function () {
    return redirect()->route('login');
});

// 2. Student Core Dashboard & Onboarding (Auth & Verified)
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Onboarding Wizard
    Route::get('/onboarding', [ProfileController::class, 'showWizard'])->name('onboarding.wizard');
    Route::post('/onboarding', [ProfileController::class, 'submitWizard'])->name('onboarding.submit');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Timetable Slots CRUD & AJAX
    Route::get('/timetable', [TimetableController::class, 'index'])->name('timetable.index');
    Route::post('/timetable', [TimetableController::class, 'store'])->name('timetable.store');
    Route::patch('/timetable/{id}', [TimetableController::class, 'update'])->name('timetable.update');
    Route::delete('/timetable/{id}', [TimetableController::class, 'destroy'])->name('timetable.destroy');
    Route::post('/timetable/generate', [TimetableController::class, 'generate'])->name('timetable.generate');
    Route::post('/timetable/reschedule', [TimetableController::class, 'reschedule'])->name('timetable.reschedule');

    // Subjects CRUD
    Route::resource('subjects', SubjectController::class)->except(['create', 'show', 'edit']);

    // Tasks CRUD & AI Fitting
    Route::resource('tasks', TaskController::class)->except(['create', 'show', 'edit']);
    Route::post('/tasks/{id}/assign-ai', [TaskController::class, 'assignAISlot'])->name('tasks.assign-ai');

    // Exams CRUD
    Route::resource('exams', ExamController::class)->except(['create', 'show', 'edit']);

    // Study Sessions & Pomodoro Timers
    Route::get('/study/timer', [PomodoroController::class, 'index'])->name('study.timer');
    Route::post('/study/timer/start', [PomodoroController::class, 'start'])->name('study.timer.start');
    Route::post('/study/timer/cycle', [PomodoroController::class, 'completeCycle'])->name('study.timer.cycle');
    
    Route::get('/study/sessions', [StudySessionController::class, 'history'])->name('study.sessions.history');
    Route::post('/study/sessions', [StudySessionController::class, 'store'])->name('study.sessions.store');
    Route::post('/study/sessions/start', [StudySessionController::class, 'start'])->name('study.sessions.start');
    Route::post('/study/sessions/stop', [StudySessionController::class, 'stop'])->name('study.sessions.stop');

    // Goals CRUD & Progress
    Route::resource('goals', GoalController::class)->except(['create', 'show', 'edit']);
    Route::post('/goals/{id}/progress', [GoalController::class, 'updateProgress'])->name('goals.progress');

    // Analytics Pages & JSON charts feeds
    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
    Route::get('/api/v1/analytics/dashboard', [AnalyticsController::class, 'dashboardData'])->name('api.analytics.dashboard');

    // Chatbot Panel
    Route::get('/chatbot', [ChatbotController::class, 'index'])->name('chatbot.index');
    Route::post('/chatbot/message', [ChatbotController::class, 'storeMessage'])->name('chatbot.message');
    Route::post('/chatbot/clear', [ChatbotController::class, 'clear'])->name('chatbot.clear');

    // Attendance Manager
    Route::resource('attendance', AttendanceController::class)->only(['index', 'store', 'destroy']);

    // Cooperative Study Groups
    Route::resource('groups', GroupStudyController::class)->only(['index', 'store']);
    Route::post('/groups/join', [GroupStudyController::class, 'join'])->name('groups.join');
    Route::post('/groups/{id}/leave', [GroupStudyController::class, 'leave'])->name('groups.leave');

    // Custom Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');

    // PDF Exports & Share Generation
    Route::get('/export/pdf', [ExportController::class, 'exportPdf'])->name('export.pdf');
    Route::post('/export/share-link', [ExportController::class, 'shareLink'])->name('export.share-link');

    // Profile Settings
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 3. Public Temporary Signed Share Route
Route::get('/share/timetable/{user}', [ExportController::class, 'share'])
    ->name('timetable.share')
    ->middleware('signed');

// 4. Administrative Control panel (Auth & Verified & Admin middlewares)
Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
    Route::post('/users/{id}/toggle-role', [AdminController::class, 'toggleRole'])->name('admin.users.toggle-role');
    Route::get('/ai-logs', [AdminController::class, 'aiLogs'])->name('admin.ai-logs');
});

require __DIR__.'/auth.php';
