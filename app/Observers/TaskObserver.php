<?php

namespace App\Observers;

use App\Models\Task;
use App\Models\TaskActivity;
use App\Models\User;
use App\Notifications\TaskStatusChanged;

class TaskObserver
{
    public function created(Task $task): void
    {
        $this->logActivity($task, 'created', null, json_encode([
            'title' => $task->title,
            'status' => $task->status,
        ]));
    }

    public function updated(Task $task): void
    {
        $changes = $task->getChanges();

        unset($changes['updated_at']);

        if (empty($changes)) {
            return;
        }

        $oldValues = [];

        foreach (array_keys($changes) as $field) {
            $oldValues[$field] = $task->getOriginal($field);
        }

        $this->logActivity(
            $task,
            'updated',
            json_encode($oldValues),
            json_encode($changes)
        );

        // Send notifications when task status changes
        if (array_key_exists('status', $changes)) {
            $oldStatus = $task->getOriginal('status');
            $newStatus = $changes['status'];

            $recipients = collect();

            $creator = User::find($task->created_by);

            if ($creator) {
                $recipients->push($creator);
            }

            $managers = User::where('role', 'manager')
                ->where('department_id', $task->department_id)
                ->get();

            $recipients = $recipients->merge($managers)
                ->unique('id');

            foreach ($recipients as $recipient) {
                if ($recipient->id !== auth()->id()) {
                    $recipient->notify(
                        new TaskStatusChanged(
                            $task,
                            $oldStatus,
                            $newStatus
                        )
                    );
                }
            }
        }
    }

    public function deleted(Task $task): void
{
    if ($task->isForceDeleting()) {
        return;
    }

    $this->logActivity($task, 'deleted', null, null);
}

    public function restored(Task $task): void
    {
        $this->logActivity($task, 'restored', null, null);
    }

    private function logActivity(
        Task $task,
        string $action,
        ?string $oldValue,
        ?string $newValue
    ): void {
        TaskActivity::create([
            'task_id' => $task->id,
            'user_id' => auth()->id() ?? $task->created_by,
            'action' => $action,
            'old_value' => $oldValue,
            'new_value' => $newValue,
        ]);
    }
}