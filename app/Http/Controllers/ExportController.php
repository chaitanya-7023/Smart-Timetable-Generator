<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\TimetableSlot;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\URL;
use Carbon\Carbon;

class ExportController extends Controller
{
    /**
     * Compile and export the weekly timetable as a PDF attachment.
     */
    public function exportPdf(Request $request)
    {
        $user = $request->user();

        // Fetch upcoming 7 days timetable slots
        $slots = $user->timetableSlots()
            ->where('date', '>=', Carbon::today()->toDateString())
            ->where('date', '<=', Carbon::today()->addDays(7)->toDateString())
            ->with('subject')
            ->orderBy('date')
            ->orderBy('start_time')
            ->get()
            ->groupBy('date');

        // Compile PDF using DomPDF Facade
        $pdf = Pdf::loadView('timetable.pdf', compact('user', 'slots'));
        
        $filename = 'study_timetable_' . Str::slug($user->name) . '_' . Carbon::today()->format('Ymd') . '.pdf';
        return $pdf->download($filename);
    }

    /**
     * Generate a secure temporary signed route valid for 7 days.
     */
    public function shareLink(Request $request)
    {
        $user = $request->user();

        // Generate temporary signed route expiring in 7 days
        $expiry = Carbon::now()->addDays(7);
        $sharedUrl = URL::temporarySignedRoute(
            'timetable.share',
            $expiry,
            ['user' => $user->id]
        );

        return response()->json([
            'success' => 'Secure shareable link successfully generated!',
            'url' => $sharedUrl,
            'expires_at' => $expiry->toDayDateTimeString(),
        ]);
    }

    /**
     * Renders a secure, public read-only timetable view for shared users.
     */
    public function share(Request $request, $userId)
    {
        $user = User::findOrFail($userId);

        // Fetch weekly slots
        $slots = $user->timetableSlots()
            ->where('date', '>=', Carbon::today()->toDateString())
            ->where('date', '<=', Carbon::today()->addDays(7)->toDateString())
            ->with('subject')
            ->orderBy('date')
            ->orderBy('start_time')
            ->get()
            ->groupBy('date');

        // Check signed URL expiration details to display on screen
        $expires = $request->input('expires');
        $expiresFormatted = $expires ? Carbon::createFromTimestamp($expires)->toDayDateTimeString() : '7 days';

        return view('timetable.share', compact('user', 'slots', 'expiresFormatted'));
    }
}

// Global helper reference fallback for Str class
if (!class_exists(\App\Http\Controllers\Str::class)) {
    class_alias(\Illuminate\Support\Str::class, \App\Http\Controllers\Str::class);
}
