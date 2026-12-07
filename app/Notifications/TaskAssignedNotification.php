<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TaskAssignedNotification extends Notification
{
    use Queueable;

    public $task;

    public function __construct(Task $task)
    {
        $this->task = $task;
    }

    // Email aur Database (In-App Bell Icon) dono par message bhejega
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $deadline = $this->task->due_at
            ? $this->task->due_at->format('d M Y, h:i A')
            : 'No fixed deadline';

        return (new MailMessage)
            ->subject('New Task Assigned: ' . $this->task->title . ' - Rockliz CRM')
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('Admin ne aapko ek naya task assign kiya hai:')
            ->line('**Project:** ' . $this->task->project->title)
            ->line('**Task:** ' . $this->task->title . ' (' . $this->task->work_type . ')')
            ->line('**Instructions:** ' . ($this->task->description ?? 'Please check dashboard for details.'))
            ->line('**Target Time:** ' . $this->task->estimated_hours . ' Hours')
            ->line('**Complete By (Deadline):** ' . $deadline)
            ->action('Open My Tasks', route('tasks.index'))
            ->line('Please complete this task within the given target time.');
    }

    public function toArray(object $notifiable): array
    {
        $deadline = $this->task->due_at
            ? $this->task->due_at->format('d M, h:i A')
            : 'N/A';

        return [
            'task_id' => $this->task->id,
            'title' => $this->task->title,
            'project' => $this->task->project->title,
            'target_hrs' => $this->task->estimated_hours,
            'deadline' => $deadline,
            'message' => "New task '{$this->task->title}' ({$this->task->estimated_hours} hrs) assigned. Due: {$deadline}",
        ];
    }
}