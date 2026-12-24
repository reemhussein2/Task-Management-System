<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskCommentRequest;
use App\Models\Task;
use App\Models\TaskComment;
use App\Models\User;
use App\Notifications\NewTaskComment;
use Illuminate\Support\Facades\Gate;

class TaskCommentController extends Controller
{
    public function store(StoreTaskCommentRequest $request, Task $task)
    {
        $comment = $task->comments()->create([
            'user_id' => auth()->id(),
            'body' => $request->validated()['body'],
        ]);

        $recipients = collect();

        $assignee = User::find($task->assigned_to);
        $creator = User::find($task->created_by);

        if ($assignee) {
            $recipients->push($assignee);
        }

        if ($creator) {
            $recipients->push($creator);
        }

        $recipients = $recipients->unique('id');

        foreach ($recipients as $recipient) {
            if ($recipient->id !== auth()->id()) {
                $recipient->notify(
                    new NewTaskComment($task, auth()->user()->name)
                );
            }
        }

        return redirect()
            ->route('tasks.show', $task)
            ->with('success', 'Comment added successfully.');
    }

    public function destroy(TaskComment $comment)
    {
        Gate::authorize('delete', $comment);

        $task = $comment->task;

        $comment->delete();

        return redirect()
            ->route('tasks.show', $task)
            ->with('success', 'Comment deleted successfully.');
    }
}