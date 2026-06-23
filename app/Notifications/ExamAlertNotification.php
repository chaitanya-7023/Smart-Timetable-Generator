<?php

namespace App\Notifications;

use App\Models\CustomNotification;
use App\Models\Exam;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Carbon\Carbon;

class ExamAlertNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected Exam $exam;
    protected int $daysRemaining;

    /**
     * Create a new notification instance.
     */
    public function __construct(Exam $exam, int $daysRemaining)
    {
        $this->exam = $exam;
        $this->daysRemaining = $daysRemaining;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        CustomNotification::create([
            'user_id' => $notifiable->id,
            'type' => 'exam_countdown',
            'title' => '🚨 Exam Countdown: ' . $this->exam->name,
            'message' => 'Only ' . $this->daysRemaining . ' days remaining until your exam on ' . Carbon::parse($this->exam->exam_date)->format('M d, Y') . '. Keep revising!',
            'is_read' => false,
            'scheduled_at' => Carbon::now(),
        ]);

        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('🚨 Exam Alert: ' . $this->exam->name . ' in ' . $this->daysRemaining . ' days!')
            ->greeting('Hey ' . $notifiable->name . '!')
            ->line('Your upcoming exam for "' . $this->exam->subject->name . '" is approaching fast.')
            ->line('Exam Name: ' . $this->exam->name)
            ->line('Exam Date: ' . Carbon::parse($this->exam->exam_date)->format('M d, Y') . ' at ' . $this->exam->exam_time)
            ->line('Days Remaining: ' . $this->daysRemaining . ' days')
            ->action('View Weekly Calendar', url('/timetable'))
            ->line('Make sure your AI scheduler is incorporating revision slots for this course!');
    }
}
