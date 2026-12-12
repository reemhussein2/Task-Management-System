<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            $companiesCount = DB::table('companies')->count();
            $departmentsCount = DB::table('departments')->count();
            $usersCount = DB::table('users')->count();
            $tasksCount = Task::count();

            return view('dashboard', compact(
                'companiesCount',
                'departmentsCount',
                'usersCount',
                'tasksCount'
            ));
        }

        if ($user->isManager()) {
            $departmentTasksByStatus = Task::where('department_id', $user->department_id)
                ->select('status', DB::raw('COUNT(*) as total'))
                ->groupBy('status')
                ->pluck('total', 'status');

            $overdueTasksCount = Task::where('department_id', $user->department_id)
                ->whereDate('due_date', '<', today())
                ->whereNotIn('status', ['completed', 'cancelled'])
                ->count();

            return view('dashboard', compact(
                'departmentTasksByStatus',
                'overdueTasksCount'
            ));
        }

        $myTasksByStatus = Task::visibleTo($user)
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $nearestDueTask = Task::visibleTo($user)
            ->whereNotNull('due_date')
            ->whereDate('due_date', '>=', today())
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->orderBy('due_date')
            ->first();

        return view('dashboard', compact(
            'myTasksByStatus',
            'nearestDueTask'
        ));
    }
}