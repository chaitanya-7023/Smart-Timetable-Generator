<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Academic Study Plan - {{ $user->name }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 11px;
            color: #333333;
            margin: 0;
            padding: 20px;
            background-color: #ffffff;
        }
        .header {
            border-bottom: 2px solid #4F6EF7;
            padding-bottom: 10px;
            margin-bottom: 25px;
        }
        .header h1 {
            font-size: 20px;
            margin: 0;
            color: #1a1d26;
            font-weight: 800;
        }
        .header p {
            margin: 5px 0 0 0;
            font-size: 10px;
            color: #666666;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .day-section {
            margin-bottom: 20px;
            page-break-inside: avoid;
        }
        .day-header {
            font-size: 12px;
            font-weight: bold;
            color: #4F6EF7;
            background-color: #f3f4f8;
            padding: 6px 12px;
            border-radius: 6px;
            margin-bottom: 8px;
        }
        .slot-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .slot-table th {
            text-align: left;
            padding: 8px 10px;
            border-bottom: 1px solid #eeeeee;
            font-size: 9px;
            text-transform: uppercase;
            color: #888888;
        }
        .slot-table td {
            padding: 10px;
            border-bottom: 1px solid #f8f9fa;
        }
        .slot-time {
            font-weight: bold;
            width: 120px;
            color: #555555;
        }
        .slot-title {
            font-size: 11px;
            font-weight: 600;
            color: #111111;
        }
        .slot-subject {
            font-weight: bold;
            font-size: 10px;
        }
        .slot-type {
            font-size: 9px;
            text-transform: uppercase;
            font-weight: bold;
            padding: 2px 6px;
            border-radius: 4px;
            display: inline-block;
        }
        .type-study {
            background-color: #eef2ff;
            color: #4F6EF7;
        }
        .type-break {
            background-color: #f1f5f9;
            color: #64748b;
        }
        .type-revision {
            background-color: #ecfdf5;
            color: #10b981;
        }
        .footer {
            margin-top: 50px;
            border-top: 1px solid #eeeeee;
            padding-top: 10px;
            text-align: center;
            font-size: 8px;
            color: #999999;
        }
    </style>
</head>
<body>

    <!-- Branding Header -->
    <div class="header">
        <h1>Weekly Study Schedule Plan</h1>
        <p>AI-Optimized for: {{ $user->name }} • Compiled: {{ Carbon\Carbon::today()->toFormattedDateString() }}</p>
    </div>

    <!-- Daily Study Calendars -->
    @forelse($slots as $date => $daySlots)
    <div class="day-section">
        <div class="day-header">
            {{ Carbon\Carbon::parse($date)->format('l, F j, Y') }}
        </div>
        
        <table class="slot-table">
            <thead>
                <tr>
                    <th style="width: 15%;">Time Slot</th>
                    <th style="width: 45%;">Study Activity Details</th>
                    <th style="width: 25%;">Linked Subject</th>
                    <th style="width: 15%;">Block Type</th>
                </tr>
            </thead>
            <tbody>
                @foreach($daySlots as $slot)
                <tr>
                    <td class="slot-time">
                        {{ $slot->start_time->format('H:i') }} - {{ $slot->end_time->format('H:i') }}
                    </td>
                    <td class="slot-title">
                        {{ $slot->title }}
                    </td>
                    <td class="slot-subject" style="color: {{ $slot->subject ? $slot->subject->color_hex : '#666666' }}">
                        {{ $slot->subject ? $slot->subject->name : 'Hydration / Stretch Break' }}
                    </td>
                    <td>
                        <span class="slot-type type-{{ $slot->slot_type }}">
                            {{ $slot->slot_type }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @empty
    <div style="text-align: center; padding: 40px; border: 1px dashed #dddddd; border-radius: 10px;">
        <h3>No study slots scheduled for this week.</h3>
    </div>
    @endforelse

    <div class="footer">
        Generated automatically by Smart Timetable Generator AI Academic Productivity Scheduler &copy; 2026.
    </div>

</body>
</html>
