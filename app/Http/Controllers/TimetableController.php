<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TimetableSlot;
use App\Models\Subject;
use App\Services\AI\AITimetableService;
use App\Services\AI\AIReschedulingService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class TimetableController extends Controller
{
    protected AITimetableService $timetableService;
    protected AIReschedulingService $reschedulingService;

    public function __construct()
    {
        $this->timetableService = new AITimetableService();
        $this->reschedulingService = new AIReschedulingService();
    }

    /**
     * Display the FullCalendar view or return slots as JSON events.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        if ($request->expectsJson() || $request->has('start')) {
            $start = Carbon::parse($request->input('start'));
            $end = Carbon::parse($request->input('end'));

            $slots = $user->timetableSlots()
                ->whereBetween('start_time', [$start, $end])
                ->with('subject')
                ->get();

            // Transform into FullCalendar format
            $events = $slots->map(function ($slot) {
                $color = $slot->subject ? $slot->subject->color_hex : '#94A3B8'; // default break color
                return [
                    'id' => $slot->id,
                    'title' => $slot->title,
                    'start' => $slot->start_time->toIso8601String(),
                    'end' => $slot->end_time->toIso8601String(),
                    'backgroundColor' => $color,
                    'borderColor' => $color,
                    'textColor' => '#ffffff',
                    'extendedProps' => [
                        'slot_type' => $slot->slot_type,
                        'is_completed' => $slot->is_completed,
                        'is_ai_generated' => $slot->is_ai_generated,
                        'subject_id' => $slot->subject_id,
                    ]
                ];
            });

            return response()->json($events);
        }

        $subjects = $user->subjects()->get();
        return view('timetable.index', compact('subjects'));
    }

    /**
     * Create a new custom calendar slot.
     */
    public function store(Request $request)
    {
        $request->validate([
            'subject_id' => ['nullable', 'exists:subjects,id'],
            'title' => ['required', 'string', 'max:100'],
            'start_time' => ['required', 'date'],
            'end_time' => ['required', 'date', 'after:start_time'],
            'slot_type' => ['required', 'in:study,break,revision'],
        ]);

        $user = $request->user();
        $start = Carbon::parse($request->input('start_time'));
        $end = Carbon::parse($request->input('end_time'));

        // Overlap verification
        $overlap = $user->timetableSlots()
            ->where(function ($query) use ($start, $end) {
                $query->where('start_time', '<', $end)
                      ->where('end_time', '>', $start);
            })
            ->exists();

        if ($overlap) {
            return response()->json(['error' => 'Conflict detected! This time block overlaps with an existing slot.'], 422);
        }

        $slot = TimetableSlot::create([
            'user_id' => $user->id,
            'subject_id' => $request->input('subject_id'),
            'title' => $request->input('title'),
            'start_time' => $start,
            'end_time' => $end,
            'date' => $start->toDateString(),
            'slot_type' => $request->input('slot_type'),
            'is_ai_generated' => false,
            'is_completed' => false,
        ]);

        return response()->json([
            'success' => 'Slot created successfully.',
            'slot' => $slot
        ]);
    }

    /**
     * Update an existing slot duration or title (handles drag-and-drop events).
     */
    public function update(Request $request, $id)
    {
        $slot = TimetableSlot::where('user_id', $request->user()->id)->findOrFail($id);

        $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:100'],
            'start_time' => ['sometimes', 'required', 'date'],
            'end_time' => ['sometimes', 'required', 'date', 'after:start_time'],
            'is_completed' => ['sometimes', 'boolean'],
        ]);

        $user = $request->user();

        if ($request->has('start_time') && $request->has('end_time')) {
            $start = Carbon::parse($request->input('start_time'));
            $end = Carbon::parse($request->input('end_time'));

            // Overlap check, ignoring current slot
            $overlap = $user->timetableSlots()
                ->where('id', '!=', $slot->id)
                ->where(function ($query) use ($start, $end) {
                    $query->where('start_time', '<', $end)
                          ->where('end_time', '>', $start);
                })
                ->exists();

            if ($overlap) {
                return response()->json(['error' => 'Conflict detected! Drag cancelled to prevent scheduling overlaps.'], 422);
            }

            $slot->start_time = $start;
            $slot->end_time = $end;
            $slot->date = $start->toDateString();
        }

        if ($request->has('title')) {
            $slot->title = $request->input('title');
        }

        if ($request->has('is_completed')) {
            $slot->is_completed = $request->input('is_completed');
            
            // Trigger Gamification XP if session is marked completed!
            if ($slot->is_completed) {
                $user->increment('xp', 10);
            } else {
                $user->decrement('xp', 10);
            }
        }

        $slot->save();

        return response()->json([
            'success' => 'Slot updated successfully.',
            'slot' => $slot,
            'user_xp' => $user->xp
        ]);
    }

    /**
     * Delete a calendar slot.
     */
    public function destroy(Request $request, $id)
    {
        $slot = TimetableSlot::where('user_id', $request->user()->id)->findOrFail($id);
        $slot->delete();

        return response()->json(['success' => 'Slot successfully deleted from calendar.']);
    }

    /**
     * Generate an AI study timetable.
     */
    public function generate(Request $request)
    {
        $user = $request->user();
        $this->timetableService->generateTimetable($user);

        return redirect()->back()->with('status', 'timetable-regenerated');
    }

    /**
     * Reschedule missed slot or register a student holiday.
     */
    public function reschedule(Request $request)
    {
        $request->validate([
            'action_type' => ['required', 'in:missed,holiday'],
            'slot_id' => ['required_if:action_type,missed', 'exists:timetable_slots,id'],
            'holiday_date' => ['required_if:action_type,holiday', 'date'],
        ]);

        $user = $request->user();

        if ($request->input('action_type') === 'missed') {
            $slot = TimetableSlot::where('user_id', $user->id)->findOrFail($request->input('slot_id'));
            $this->reschedulingService->rescheduleAfterMiss($user, $slot);
            return redirect()->back()->with('status', 'slot-rescheduled');
        } else {
            $date = Carbon::parse($request->input('holiday_date'));
            $this->reschedulingService->rescheduleForHoliday($user, $date);
            return redirect()->back()->with('status', 'holiday-rescheduled');
        }
    }
}
