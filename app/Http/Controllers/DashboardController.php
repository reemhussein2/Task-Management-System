<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\TaskActivity;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $user = auth()->user();

        // Admin Dashboard
        if ($user->isAdmin()) {
            $companiesCount = DB::table('companies')->count();
            $departmentsCount = DB::table('departments')->count();
            $usersCount = User::count();
            $tasksCount = Task::count();

            $tasksByStatus = Task::select('status', DB::raw('COUNT(*) as total'))
                ->groupBy('status')
                ->pluck('total', 'status');

            $latestActivities = TaskActivity::with(['user', 'task'])
                ->latest()
                ->take(10)
                ->get();

            return view('dashboard', compact(
                'companiesCount',
                'departmentsCount',
                'usersCount',
                'tasksCount',
                'tasksByStatus',
                'latestActivities'
            ));
        }

        // Manager Dashboard
        if ($user->isManager()) {
            $departmentTasksByStatus = Task::where('department_id', $user->department_id)
                ->select('status', DB::raw('COUNT(*) as total'))
                ->groupBy('status')
                ->pluck('total', 'status');

            $overdueTasks = Task::where('department_id', $user->department_id)
                ->whereDate('due_date', '<', today())
                ->whereNotIn('status', ['completed', 'cancelled'])
                ->orderBy('due_date')
                ->get();

            $productiveEmployees = Task::with('assignee')
                ->select('assigned_to', DB::raw('COUNT(*) as completed_tasks'))
                ->where('department_id', $user->department_id)
                ->where('status', 'completed')
                ->whereMonth('completed_at', now()->month)
                ->whereYear('completed_at', now()->year)
                ->whereNotNull('assigned_to')
                ->groupBy('assigned_to')
                ->orderByDesc('completed_tasks')
                ->take(5)
                ->get();

            return view('dashboard', compact(
                'departmentTasksByStatus',
                'overdueTasks',
                'productiveEmployees'
            ));
        }

        // Employee Dashboard
        $myTasksByStatus = Task::where('assigned_to', $user->id)
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $upcomingTasks = Task::where('assigned_to', $user->id)
            ->whereNotNull('due_date')
            ->whereBetween('due_date', [today(), today()->addDays(3)])
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->orderBy('due_date')
            ->get();

        $latestNotifications = $user->notifications()
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'myTasksByStatus',
            'upcomingTasks',
            'latestNotifications'
        ));
    }
}