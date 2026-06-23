<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\TimetableController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\StudySessionController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\GoalController;

// Grouping all /api/v1/ routes with auth:sanctum
Route::middleware('auth:sanctum')->prefix('v1')->group(function () {
    
    // User profile endpoint
    Route::get('/user', function (Request $request) {
        return response()->json($request->user());
    });

    // 1. Timetable Slots API
    Route::get('/timetable', [TimetableController::class, 'index'])->name('api.timetable.index');
    Route::post('/timetable', [TimetableController::class, 'store'])->name('api.timetable.store');
    Route::patch('/timetable/{id}', [TimetableController::class, 'update'])->name('api.timetable.update');
    Route::delete('/timetable/{id}', [TimetableController::class, 'destroy'])->name('api.timetable.destroy');
    Route::post('/timetable/generate', [TimetableController::class, 'generate'])->name('api.timetable.generate');
    Route::post('/timetable/reschedule', [TimetableController::class, 'reschedule'])->name('api.timetable.reschedule');

    // 2. Tasks CRUD API
    Route::get('/tasks', [TaskController::class, 'index'])->name('api.tasks.index');
    Route::post('/tasks', [TaskController::class, 'store'])->name('api.tasks.store');
    Route::patch('/tasks/{id}', [TaskController::class, 'update'])->name('api.tasks.update');
    Route::delete('/tasks/{id}', [TaskController::class, 'destroy'])->name('api.tasks.destroy');

    // 3. Subjects CRUD API
    Route::get('/subjects', [SubjectController::class, 'index'])->name('api.subjects.index');
    Route::post('/subjects', [SubjectController::class, 'store'])->name('api.subjects.store');
    Route::patch('/subjects/{id}', [SubjectController::class, 'update'])->name('api.subjects.update');
    Route::delete('/subjects/{id}', [SubjectController::class, 'destroy'])->name('api.subjects.destroy');

    // 4. Study Sessions API
    Route::post('/study-sessions/start', [StudySessionController::class, 'start'])->name('api.study-sessions.start');
    Route::post('/study-sessions/stop', [StudySessionController::class, 'stop'])->name('api.study-sessions.stop');

    // 5. Analytics API
    Route::get('/analytics/dashboard', [AnalyticsController::class, 'dashboardData'])->name('api.analytics.dashboard.v1');

    // 6. Chatbot Assistant API
    Route::post('/chatbot/message', [ChatbotController::class, 'storeMessage'])->name('api.chatbot.message');

    // 7. Notifications API
    Route::get('/notifications', [NotificationController::class, 'index'])->name('api.notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('api.notifications.read');

    // 8. Goals API
    Route::get('/goals', [GoalController::class, 'index'])->name('api.goals.index');
    Route::post('/goals/{id}/update-progress', [GoalController::class, 'updateProgress'])->name('api.goals.update-progress');
});
