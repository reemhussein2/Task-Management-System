<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use App\Models\User;
use App\Notifications\TaskAssigned;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Http\Requests\FilterTaskRequest;
use App\Models\Department;

class TaskController extends Controller
{
   public function index(FilterTaskRequest $request)
{
    $user = auth()->user();

    $filters = $request->validated();

    $query = Task::visibleTo($user);

    // Search
    if (!empty($filters['search'])) {
        $query->where(function ($q) use ($filters) {
            $q->where('title', 'like', '%' . $filters['search'] . '%')
                ->orWhere('description', 'like', '%' . $filters['search'] . '%');
        });
    }

    // Filter by status
    if (!empty($filters['status'])) {
        $query->where('status', $filters['status']);
    }

    // Filter by priority
    if (!empty($filters['priority'])) {
        $query->where('priority', $filters['priority']);
    }

    // Filter by department
    if (!empty($filters['department_id'])) {
        $query->where('department_id', $filters['department_id']);
    }

    // Sorting
    $sort = $filters['sort'] ?? 'created_at';
    $direction = $filters['direction'] ?? 'desc';

    $query->orderBy($sort, $direction);

    $tasks = $query->with(['department', 'assignee'])
        ->paginate(10)
        ->withQueryString();

    $departments = Department::when(
        $user->isManager(),
        fn ($q) => $q->where('id', $user->department_id)
    )->get();

    return view('tasks.index', compact('tasks', 'departments', 'filters'));
}

    public function create()
    {
        Gate::authorize('create', Task::class);

        $user = auth()->user();

        $departments = \App\Models\Department::when(
            $user->isManager(),
            fn ($query) => $query->where('id', $user->department_id)
        )->get();

        $employees = User::where('role', 'employee')
            ->where('is_active', true)
            ->when(
                $user->isManager(),
                fn ($query) => $query->where('department_id', $user->department_id)
            )
            ->get();

        return view('tasks.create', compact('departments', 'employees'));
    }

    public function store(StoreTaskRequest $request)
    {
        $data = $request->validated();
        $data['created_by'] = auth()->id();

        $task = Task::create($data);

        if ($task->assigned_to && $task->assigned_to != auth()->id()) {
            $assignee = User::find($task->assigned_to);

            $assignee?->notify(new TaskAssigned($task));
        }

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task created successfully.');
    }

    public function show(Task $task)
    {
        Gate::authorize('view', $task);

        $task->load([
            'comments.user',
            'activities.user',
        ]);

        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        Gate::authorize('update', $task);

        $user = auth()->user();

        $departments = \App\Models\Department::when(
            $user->isManager(),
            fn ($query) => $query->where('id', $user->department_id)
        )->get();

        $employees = User::where('role', 'employee')
            ->where('is_active', true)
            ->when(
                $user->isManager(),
                fn ($query) => $query->where('department_id', $user->department_id)
            )
            ->get();

        return view('tasks.edit', compact('task', 'departments', 'employees'));
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        $oldAssigneeId = $task->assigned_to;

        $task->update($request->validated());

        if (
            $task->assigned_to &&
            $task->assigned_to != $oldAssigneeId &&
            $task->assigned_to != auth()->id()
        ) {
            $assignee = User::find($task->assigned_to);

            $assignee?->notify(new TaskAssigned($task));
        }

        return redirect()
            ->route('tasks.show', $task)
            ->with('success', 'Task updated successfully.');
    }

    public function updateStatus(Request $request, Task $task)
    {
        Gate::authorize('changeStatus', $task);

        $validated = $request->validate([
            'status' => 'required|in:pending,in_progress,completed',
        ]);

        $task->update([
            'status' => $validated['status'],
            'completed_at' => $validated['status'] === 'completed'
                ? now()
                : null,
        ]);

        return redirect()
            ->route('tasks.show', $task)
            ->with('success', 'Task status updated successfully.');
    }

    public function destroy(Task $task)
    {
        Gate::authorize('delete', $task);

        $task->delete();

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task deleted successfully.');
    }

    // Trash
    public function trash()
    {
        Gate::authorize('viewTrash', Task::class);

        $tasks = Task::onlyTrashed()
            ->when(
                auth()->user()->isManager(),
                fn ($query) => $query->where(
                    'department_id',
                    auth()->user()->department_id
                )
            )
            ->with(['creator', 'assignee', 'department'])
            ->latest('deleted_at')
            ->paginate(10);

        return view('tasks.trash', compact('tasks'));
    }

    // Restore Task
    public function restore(Task $task)
    {
        Gate::authorize('restore', $task);

        $task->restore();

        return redirect()
            ->route('tasks.trash')
            ->with('success', 'Task restored successfully.');
    }

    // Permanently Delete Task
    public function forceDelete(Task $task)
{
    Gate::authorize('forceDelete', $task);

    $task->comments()->delete();
    $task->activities()->delete();

    $task->forceDelete();

    return redirect()
        ->route('tasks.trash')
        ->with('success', 'Task permanently deleted.');
}
}