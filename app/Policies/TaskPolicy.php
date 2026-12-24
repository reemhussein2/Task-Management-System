<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Task $task): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isManager()) {
            return $task->department_id === $user->department_id;
        }

        if ($user->isEmployee()) {
            return $task->assigned_to === $user->id
                || $task->created_by === $user->id;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isManager();
    }

    public function update(User $user, Task $task): bool
    {
        return $user->isAdmin()
            || ($user->isManager()
                && $task->department_id === $user->department_id);
    }

    public function delete(User $user, Task $task): bool
    {
        return $user->isAdmin()
            || ($user->isManager()
                && $task->department_id === $user->department_id);
    }

    public function viewTrash(User $user): bool
    {
        return $user->isAdmin() || $user->isManager();
    }

    public function restore(User $user, Task $task): bool
    {
        return $user->isAdmin()
            || ($user->isManager()
                && $task->department_id === $user->department_id);
    }

    public function forceDelete(User $user, Task $task): bool
    {
        return $user->isAdmin()
            || ($user->isManager()
                && $task->department_id === $user->department_id);
    }

    public function changeStatus(User $user, Task $task): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isManager()) {
            return $task->department_id === $user->department_id;
        }

        if ($user->isEmployee()) {
            return $task->assigned_to === $user->id;
        }

        return false;
    }

    public function assign(
        User $user,
        Task $task,
        User $assignee
    ): bool {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isManager()
            && $task->department_id === $user->department_id
            && $assignee->role === \App\Enums\UserRole::EMPLOYEE
            && $assignee->department_id === $user->department_id;
    }

    public function comment(User $user, Task $task): bool
    {
        return $this->view($user, $task);
    }
}