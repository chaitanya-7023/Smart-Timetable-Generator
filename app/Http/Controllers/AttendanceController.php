<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\Subject;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    /**
     * Display current student attendance summaries.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $subjects = $user->subjects()->get();

        $attendanceStats = $subjects->map(function ($sub) use ($user) {
            $records = $user->attendance()->where('subject_id', $sub->id)->get();
            $total = $records->count();
            
            $present = $records->where('status', 'present')->count();
            $late = $records->where('status', 'late')->count();
            $absent = $records->where('status', 'absent')->count();

            // Late counts as 80% present or full presence based on standard. We scale as present for percentage but track lates.
            // Let's count present + late as attended.
            $attended = $present + $late;
            $percentage = $total > 0 ? round(($attended / $total) * 100, 1) : 100.0;

            return (object) [
                'subject' => $sub,
                'total' => $total,
                'present' => $present,
                'late' => $late,
                'absent' => $absent,
                'percentage' => $percentage,
                'is_low' => $percentage < 75.0,
            ];
        });

        // Fetch recent attendance logs
        $logs = $user->attendance()
            ->with('subject')
            ->orderBy('date', 'desc')
            ->take(20)
            ->get();

        return view('attendance.index', compact('attendanceStats', 'logs', 'subjects'));
    }

    /**
     * Mark attendance for a subject on a specific date.
     */
    public function store(Request $request)
    {
        $request->validate([
            'subject_id' => ['required', 'exists:subjects,id'],
            'date' => ['required', 'date', 'before_or_equal:today'],
            'status' => ['required', 'in:present,absent,late'],
        ]);

        $user = $request->user();
        $date = Carbon::parse($request->input('date'))->toDateString();

        // Check if a record already exists for the subject and date
        $attendance = Attendance::updateOrCreate(
            [
                'user_id' => $user->id,
                'subject_id' => $request->input('subject_id'),
                'date' => $date
            ],
            [
                'status' => $request->input('status')
            ]
        );

        // Attendance Alert Trigger (Mail/Notification can be added, but here direct feedback)
        $records = $user->attendance()->where('subject_id', $request->input('subject_id'))->get();
        $total = $records->count();
        $attended = $records->whereIn('status', ['present', 'late'])->count();
        $percentage = $total > 0 ? ($attended / $total) * 100 : 100;

        if ($percentage < 75) {
            // Trigger local database notification of risk
            try {
                \App\Models\CustomNotification::create([
                    'user_id' => $user->id,
                    'type' => 'attendance_warning',
                    'title' => 'Attendance Alert!',
                    'message' => "Your attendance in '{$attendance->subject->name}' has dropped to " . round($percentage, 1) . "%, which is below the required 75% floor. Please attend upcoming lectures!",
                ]);
            } catch (\Exception $ex) {
                // Log and ignore
            }
        }

        return redirect()->back()->with('success', 'Attendance marked successfully!');
    }

    /**
     * Delete an attendance log.
     */
    public function destroy(Request $request, $id)
    {
        $attendance = Attendance::where('user_id', $request->user()->id)->findOrFail($id);
        $attendance->delete();

        return redirect()->back()->with('success', 'Attendance log deleted.');
    }
}
