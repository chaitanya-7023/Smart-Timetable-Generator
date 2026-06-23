<?php

namespace App\Notifications;

use App\Models\CustomNotification;
use App\Models\Goal;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Carbon\Carbon;

class GoalAchievedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected Goal $goal;

    /**
     * Create a new notification instance.
     */
    public function __construct(Goal $goal)
    {
        $this->goal = $goal;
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
            'type' => 'goal_achieved',
            'title' => '🎉 Goal Accomplished: ' . $this->goal->title,
            'message' => 'Congratulations! You successfully reached 100% of your goal: "' . $this->goal->title . '" (+50 XP)',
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
            ->subject('🎉 Academic Goal Achieved: ' . $this->goal->title)
            ->greeting('Hey ' . $notifiable->name . '!')
            ->line('Huge congratulations are in order! You have successfully completed your milestone goal:')
            ->line('Goal: "' . $this->goal->title . '"')
            ->line('Subject: ' . ($this->goal->subject ? $this->goal->subject->name : 'General Academic'))
            ->line('Target Value: ' . $this->goal->target_value . ' hours/tasks')
            ->action('Celebrate in Dashboard', url('/dashboard'))
            ->line('Keep setting smart academic targets to level up your XP!');
    }
}
