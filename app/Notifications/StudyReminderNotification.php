<?php

namespace App\Notifications;

use App\Models\CustomNotification;
use App\Models\TimetableSlot;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Carbon\Carbon;

class StudyReminderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected TimetableSlot $slot;

    /**
     * Create a new notification instance.
     */
    public function __construct(TimetableSlot $slot)
    {
        $this->slot = $slot;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        // Write to Custom Database Notification Table
        CustomNotification::create([
            'user_id' => $notifiable->id,
            'type' => 'study_reminder',
            'title' => '📅 Upcoming Study Block: ' . $this->slot->title,
            'message' => 'Your scheduled session starts at ' . Carbon::parse($this->slot->start_time)->format('H:i') . '. Get ready!',
            'is_read' => false,
            'scheduled_at' => Carbon::parse($this->slot->start_time),
        ]);

        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('📅 Study Reminder: ' . $this->slot->title)
            ->greeting('Hey ' . $notifiable->name . '!')
            ->line('This is a gentle reminder that your scheduled focus block "' . $this->slot->title . '" starts soon.')
            ->line('Start Time: ' . Carbon::parse($this->slot->start_time)->format('M d, Y H:i'))
            ->line('Subject: ' . ($this->slot->subject ? $this->slot->subject->name : 'General Break/Study'))
            ->action('Launch Pomodoro Clock', url('/study/timer'))
            ->line('Consistent study streaks boost your GPA. Good luck!');
    }
}
