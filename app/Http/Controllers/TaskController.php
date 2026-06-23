<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Subject;
use App\Models\TimetableSlot;
use Carbon\Carbon;

class TaskController extends Controller
{
    /**
     * Display a listing of tasks (supports Kanban + List views).
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $tasks = $user->tasks()->with('subject')->orderBy('due_date')->get();
        $subjects = $user->subjects()->get();

        // Group tasks for Kanban columns
        $pending = $tasks->where('status', 'pending');
        $inProgress = $tasks->where('status', 'in_progress');
        $completed = $tasks->where('status', 'completed');

        return view('tasks.index', compact('tasks', 'subjects', 'pending', 'inProgress', 'completed'));
    }

    /**
     * Store a newly created task.
     */
    public function store(Request $request)
    {
        $request->validate([
            'subject_id' => ['nullable', 'exists:subjects,id'],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'due_date' => ['nullable', 'date', 'after_or_equal:today'],
            'priority' => ['required', 'in:low,medium,high'],
            'status' => ['required', 'in:pending,in_progress,completed'],
        ]);

        $task = Task::create([
            'user_id' => $request->user()->id,
            'subject_id' => $request->input('subject_id'),
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'due_date' => $request->input('due_date'),
            'priority' => $request->input('priority'),
            'status' => $request->input('status'),
            'ai_slotted' => false,
        ]);

        return redirect()->route('tasks.index')->with('success', "Task '{$task->title}' added successfully.");
    }

    /**
     * Update an existing task (supports AJAX status changes).
     */
    public function update(Request $request, $id)
    {
        $task = Task::where('user_id', $request->user()->id)->findOrFail($id);

        $request->validate([
            'subject_id' => ['sometimes', 'nullable', 'exists:subjects,id'],
            'title' => ['sometimes', 'required', 'string', 'max:150'],
            'description' => ['sometimes', 'nullable', 'string'],
            'due_date' => ['sometimes', 'nullable', 'date'],
            'priority' => ['sometimes', 'required', 'in:low,medium,high'],
            'status' => ['sometimes', 'required', 'in:pending,in_progress,completed'],
        ]);

        $task->update($request->only([
            'subject_id', 'title', 'description', 'due_date', 'priority', 'status'
        ]));

        if ($request->expectsJson()) {
            return response()->json([
                'success' => 'Task updated successfully.',
                'task' => $task
            ]);
        }

        return redirect()->route('tasks.index')->with('success', "Task '{$task->title}' updated successfully.");
    }

    /**
     * Delete a task.
     */
    public function destroy(Request $request, $id)
    {
        $task = Task::where('user_id', $request->user()->id)->findOrFail($id);
        $title = $task->title;
        $task->delete();

        if ($request->expectsJson()) {
            return response()->json(['success' => 'Task deleted successfully.']);
        }

        return redirect()->route('tasks.index')->with('success', "Task '{$title}' deleted successfully.");
    }

    /**
     * Automatically allocate a study block in the calendar for a specific task.
     */
    public function assignAISlot(Request $request, $id)
    {
        $user = $request->user();
        $task = Task::where('user_id', $user->id)->findOrFail($id);

        if ($task->status === 'completed') {
            return redirect()->back()->with('error', 'Cannot assign calendar slot to a completed task!');
        }

        // Find an empty 1-hour study slot in the user's preferred times over the next 3 days
        $targetDate = $task->due_date ? Carbon::parse($task->due_date)->subDay() : Carbon::tomorrow();
        if ($targetDate->lt(Carbon::today())) {
            $targetDate = Carbon::tomorrow();
        }

        $preferredStartStr = $user->preferred_study_start ?? '09:00:00';
        $preferredEndStr = $user->preferred_study_end ?? '21:00:00';

        $startStr = $targetDate->toDateString() . ' ' . $preferredStartStr;
        $endStr = $targetDate->toDateString() . ' ' . $preferredEndStr;

        $start = Carbon::parse($startStr);
        $endBound = Carbon::parse($endStr);

        $allocated = false;

        // Loop to find an available 1-hour slot
        while ($start->copy()->addHour()->lte($endBound)) {
            $end = $start->copy()->addHour();
            
            // Check for overlaps
            $overlap = $user->timetableSlots()
                ->where('start_time', '<', $end)
                ->where('end_time', '>', $start)
                ->exists();

            if (!$overlap) {
                // Create study slot
                TimetableSlot::create([
                    'user_id' => $user->id,
                    'subject_id' => $task->subject_id,
                    'title' => "Task Block: " . $task->title,
                    'start_time' => $start,
                    'end_time' => $end,
                    'date' => $targetDate->toDateString(),
                    'slot_type' => 'study',
                    'is_ai_generated' => true,
                    'is_completed' => false,
                ]);

                $task->update(['ai_slotted' => true]);
                $allocated = true;
                break;
            }

            // Move search cursor 90 minutes forward (leaves break margin)
            $start->addMinutes(90);
        }

        if ($allocated) {
            return redirect()->route('timetable.index')->with('success', "AI successfully scheduled a 1-hour study block for '{$task->title}' on {$targetDate->toDateString()}!");
        }

        return redirect()->back()->with('error', 'AI could not find a free slot before the task due date. Try opening up hours in your calendar!');
    }
}
