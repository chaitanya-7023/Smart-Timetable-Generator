<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    /**
     * Display the onboarding wizard.
     */
    public function showWizard(Request $request): View
    {
        // If user is already onboarded, redirect them to the dashboard
        if ($request->user()->preferred_study_start) {
            return view('dashboard.index'); // or redirect to route('dashboard')
        }

        return view('onboarding.wizard');
    }

    /**
     * Submit onboarding wizard data.
     */
    public function submitWizard(Request $request): RedirectResponse
    {
        $request->validate([
            'onboarding_data' => ['required', 'json'],
        ]);

        $data = json_decode($request->input('onboarding_data'), true);
        $user = $request->user();

        // 1. Save user routine preferences
        $user->update([
            'preferred_study_start' => $data['preferred_study_start'] ?? '09:00:00',
            'preferred_study_end' => $data['preferred_study_end'] ?? '21:00:00',
            'daily_study_hours' => $data['daily_study_hours'] ?? 4,
            'xp' => $user->xp ?: 50, // Grant onboarding completion XP!
            'badges' => $user->badges ?: ['Early Bird'],
        ]);

        // 2. Clear out any dummy subjects if they exist (to prevent duplicates)
        $user->subjects()->delete();

        // 3. Save subjects and associated exams
        if (!empty($data['subjects'])) {
            foreach ($data['subjects'] as $sub) {
                if (empty($sub['name'])) continue;

                $subject = \App\Models\Subject::create([
                    'user_id' => $user->id,
                    'name' => $sub['name'],
                    'difficulty' => $sub['difficulty'] ?? 3,
                    'color_hex' => $sub['color_hex'] ?? '#4F6EF7',
                    'exam_date' => !empty($sub['exam_date']) ? $sub['exam_date'] : null,
                    'target_hours' => $sub['target_hours'] ?? 6,
                ]);

                // Create associated exam record if exam date is supplied
                if (!empty($sub['exam_date'])) {
                    \App\Models\Exam::create([
                        'user_id' => $user->id,
                        'subject_id' => $subject->id,
                        'name' => $subject->name . ' Final Exam',
                        'exam_date' => $sub['exam_date'],
                        'exam_time' => '10:00:00',
                        'venue' => 'Main Exam Center',
                        'preparation_percentage' => 10,
                    ]);
                }
            }
        }

        // 4. Dispatch the background AI Timetable generator
        // We will call the timetable service directly as fallback if the queue driver is slow.
        try {
            if (class_exists(\App\Jobs\GenerateAITimetableJob::class)) {
                \App\Jobs\GenerateAITimetableJob::dispatch($user);
            } else {
                // If the job skeleton is not fully wired yet, trigger service directly
                $service = new \App\Services\AI\AITimetableService();
                $service->generateTimetable($user);
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::warning('AI Timetable generation during onboarding skipped/failed: ' . $e->getMessage());
        }

        return redirect()->route('dashboard')->with('status', 'onboarding-completed');
    }
}
