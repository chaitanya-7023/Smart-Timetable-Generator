<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Exam;
use App\Models\Subject;
use Carbon\Carbon;

class ExamController extends Controller
{
    /**
     * Display a listing of exams with countdown stats.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $exams = $user->exams()
            ->with('subject')
            ->orderBy('exam_date')
            ->get()
            ->map(function ($ex) {
                $days = Carbon::now()->diffInDays($ex->exam_date, false);
                $ex->days_remaining = max($days, 0);

                // Urgency color assignment (red < 7 days, amber < 14, green >= 14)
                if ($ex->days_remaining < 7) {
                    $ex->urgency_color = 'rose';
                    $ex->urgency_bg = 'bg-rose-500/10 text-rose-400 border-rose-500/25';
                } elseif ($ex->days_remaining < 14) {
                    $ex->urgency_color = 'amber';
                    $ex->urgency_bg = 'bg-amber-500/10 text-amber-400 border-amber-500/25';
                } else {
                    $ex->urgency_color = 'emerald';
                    $ex->urgency_bg = 'bg-emerald-500/10 text-emerald-400 border-emerald-500/25';
                }

                return $ex;
            });

        $subjects = $user->subjects()->get();

        return view('exams.index', compact('exams', 'subjects'));
    }

    /**
     * Store a newly created exam.
     */
    public function store(Request $request)
    {
        $request->validate([
            'subject_id' => ['required', 'exists:subjects,id'],
            'name' => ['required', 'string', 'max:150'],
            'exam_date' => ['required', 'date', 'after_or_equal:today'],
            'exam_time' => ['nullable', 'date_format:H:i'],
            'venue' => ['nullable', 'string', 'max:150'],
            'preparation_percentage' => ['required', 'integer', 'between:0,100'],
        ]);

        $exam = Exam::create([
            'user_id' => $request->user()->id,
            'subject_id' => $request->input('subject_id'),
            'name' => $request->input('name'),
            'exam_date' => $request->input('exam_date'),
            'exam_time' => $request->input('exam_time'),
            'venue' => $request->input('venue'),
            'preparation_percentage' => $request->input('preparation_percentage'),
        ]);

        return redirect()->route('exams.index')->with('success', "Exam '{$exam->name}' mapped successfully.");
    }

    /**
     * Update an existing exam.
     */
    public function update(Request $request, $id)
    {
        $exam = Exam::where('user_id', $request->user()->id)->findOrFail($id);

        $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'exam_date' => ['required', 'date'],
            'exam_time' => ['nullable'],
            'venue' => ['nullable', 'string', 'max:150'],
            'preparation_percentage' => ['required', 'integer', 'between:0,100'],
        ]);

        $exam->update([
            'name' => $request->input('name'),
            'exam_date' => $request->input('exam_date'),
            'exam_time' => $request->input('exam_time'),
            'venue' => $request->input('venue'),
            'preparation_percentage' => $request->input('preparation_percentage'),
        ]);

        return redirect()->route('exams.index')->with('success', "Exam '{$exam->name}' updated successfully.");
    }

    /**
     * Delete an exam.
     */
    public function destroy(Request $request, $id)
    {
        $exam = Exam::where('user_id', $request->user()->id)->findOrFail($id);
        $name = $exam->name;
        $exam->delete();

        return redirect()->route('exams.index')->with('success', "Exam '{$name}' deleted successfully.");
    }
}
