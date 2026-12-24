<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewTaskComment extends Notification
{
    use Queueable;

    public function __construct(
        public Task $task,
        public string $commenterName
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'task_id' => $this->task->id,
            'task_title' => $this->task->title,
            'commenter_name' => $this->commenterName,
            'message' => $this->commenterName . ' added a new comment.',
            'url' => route('tasks.show', $this->task),
        ];
    }
}