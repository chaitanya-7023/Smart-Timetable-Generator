<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subject;
use Carbon\Carbon;

class SubjectController extends Controller
{
    /**
     * Display a listing of subjects with study progress stats.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        
        $subjects = $user->subjects()
            ->withCount('tasks')
            ->withCount('exams')
            ->get()
            ->map(function ($sub) use ($user) {
                // Calculate total study time logged
                $minutes = $user->studySessions()->where('subject_id', $sub->id)->sum('duration_minutes');
                $sub->hours_logged = round($minutes / 60, 1);
                
                // Progress percentage vs target hours
                $sub->progress_percentage = $sub->target_hours > 0 
                    ? min(round(($sub->hours_logged / $sub->target_hours) * 100), 100) 
                    : 0;

                // Upcoming exam details
                $nextExam = $user->exams()
                    ->where('subject_id', $sub->id)
                    ->where('exam_date', '>=', Carbon::today())
                    ->orderBy('exam_date')
                    ->first();

                if ($nextExam) {
                    $sub->days_to_exam = Carbon::now()->diffInDays($nextExam->exam_date, false);
                } else {
                    $sub->days_to_exam = null;
                }

                return $sub;
            });

        return view('subjects.index', compact('subjects'));
    }

    /**
     * Store a newly created subject.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'difficulty' => ['required', 'integer', 'between:1,5'],
            'color_hex' => ['required', 'string', 'regex:/^#[a-fA-F0-9]{6}$/'],
            'target_hours' => ['required', 'integer', 'between:1,100'],
            'exam_date' => ['nullable', 'date', 'after_or_equal:today'],
        ]);

        $user = $request->user();

        $subject = Subject::create([
            'user_id' => $user->id,
            'name' => $request->input('name'),
            'difficulty' => $request->input('difficulty'),
            'color_hex' => $request->input('color_hex'),
            'target_hours' => $request->input('target_hours'),
            'exam_date' => $request->input('exam_date'),
        ]);

        return redirect()->route('subjects.index')->with('success', "Subject '{$subject->name}' added successfully.");
    }

    /**
     * Update an existing subject.
     */
    public function update(Request $request, $id)
    {
        $subject = Subject::where('user_id', $request->user()->id)->findOrFail($id);

        $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'difficulty' => ['required', 'integer', 'between:1,5'],
            'color_hex' => ['required', 'string', 'regex:/^#[a-fA-F0-9]{6}$/'],
            'target_hours' => ['required', 'integer', 'between:1,100'],
            'exam_date' => ['nullable', 'date'],
        ]);

        $subject->update([
            'name' => $request->input('name'),
            'difficulty' => $request->input('difficulty'),
            'color_hex' => $request->input('color_hex'),
            'target_hours' => $request->input('target_hours'),
            'exam_date' => $request->input('exam_date'),
        ]);

        return redirect()->route('subjects.index')->with('success', "Subject '{$subject->name}' updated successfully.");
    }

    /**
     * Delete a subject.
     */
    public function destroy(Request $request, $id)
    {
        $subject = Subject::where('user_id', $request->user()->id)->findOrFail($id);
        $name = $subject->name;
        $subject->delete();

        return redirect()->route('subjects.index')->with('success', "Subject '{$name}' deleted successfully.");
    }
}
