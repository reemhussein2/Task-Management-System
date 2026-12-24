<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-2xl text-gray-800">
                    Dashboard
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Welcome, {{ auth()->user()->name }}
                </p>
            </div>
            <span class="px-4 py-2 rounded-full text-sm font-semibold"
                  style="background-color: #EEF2FF; color: #4338CA;">
                {{ ucfirst(auth()->user()->role->value ?? auth()->user()->role) }}
            </span>
        </div>
    </x-slot>

    <div class="py-10" style="background-color: #F8FAFC; min-height: 80vh;">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white rounded-2xl shadow-sm p-6 sm:p-8">

                {{-- ADMIN DASHBOARD --}}
                @if (auth()->user()->isAdmin())

                    <div class="mb-8">
                        <h3 class="text-xl font-bold text-gray-800">
                            Admin Overview
                        </h3>
                        <p class="text-sm text-gray-500 mt-1">
                            Overview of the system and its activities.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

                        <div class="rounded-xl p-5 border" style="background-color: #EEF2FF; border-color: #C7D2FE;">
                            <p class="text-sm font-semibold text-indigo-700">Companies</p>
                            <h4 class="text-3xl font-bold text-indigo-900 mt-3">
                                {{ $companiesCount }}
                            </h4>
                        </div>

                        <div class="rounded-xl p-5 border" style="background-color: #ECFDF5; border-color: #A7F3D0;">
                            <p class="text-sm font-semibold text-green-700">Departments</p>
                            <h4 class="text-3xl font-bold text-green-900 mt-3">
                                {{ $departmentsCount }}
                            </h4>
                        </div>

                        <div class="rounded-xl p-5 border" style="background-color: #FFF7ED; border-color: #FED7AA;">
                            <p class="text-sm font-semibold text-orange-700">Users</p>
                            <h4 class="text-3xl font-bold text-orange-900 mt-3">
                                {{ $usersCount }}
                            </h4>
                        </div>

                        <div class="rounded-xl p-5 border" style="background-color: #FDF2F8; border-color: #FBCFE8;">
                            <p class="text-sm font-semibold text-pink-700">Tasks</p>
                            <h4 class="text-3xl font-bold text-pink-900 mt-3">
                                {{ $tasksCount }}
                            </h4>
                        </div>

                    </div>

                    <div class="mt-10">
                        <h4 class="text-lg font-bold text-gray-800 mb-4">
                            Tasks by Status
                        </h4>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            @foreach (['pending', 'in_progress', 'completed'] as $status)
                                <div class="border rounded-xl p-5">
                                    <p class="text-sm text-gray-500">
                                        {{ ucfirst(str_replace('_', ' ', $status)) }}
                                    </p>
                                    <p class="text-2xl font-bold text-gray-800 mt-2">
                                        {{ $tasksByStatus[$status] ?? 0 }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-10">
                        <h4 class="text-lg font-bold text-gray-800 mb-4">
                            Latest 10 Activities
                        </h4>

                        <div class="overflow-x-auto border rounded-xl">
                            <table class="w-full text-left">
                                <thead style="background-color: #F5F3FF;">
                                    <tr>
                                        <th class="p-4 text-sm">User</th>
                                        <th class="p-4 text-sm">Task</th>
                                        <th class="p-4 text-sm">Action</th>
                                        <th class="p-4 text-sm">Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($latestActivities as $activity)
                                        <tr class="border-t">
                                            <td class="p-4 text-sm text-gray-700">
                                                {{ $activity->user->name ?? 'Unknown' }}
                                            </td>
                                            <td class="p-4 text-sm text-gray-700">
                                                {{ $activity->task->title ?? 'Task unavailable' }}
                                            </td>
                                            <td class="p-4 text-sm text-gray-700">
                                                {{ ucfirst($activity->action) }}
                                            </td>
                                            <td class="p-4 text-sm text-gray-500">
                                                {{ $activity->created_at->format('Y-m-d H:i') }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="p-5 text-center text-gray-500">
                                                No activities found.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                {{-- MANAGER DASHBOARD --}}
                @elseif (auth()->user()->isManager())

                    <div class="mb-8">
                        <h3 class="text-xl font-bold text-gray-800">
                            Manager Overview
                        </h3>
                        <p class="text-sm text-gray-500 mt-1">
                            Monitor your department's tasks and employees.
                        </p>
                    </div>

                    <h4 class="text-lg font-bold text-gray-800 mb-4">
                        Department Tasks by Status
                    </h4>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        @foreach (['pending', 'in_progress', 'completed'] as $status)
                            <div class="border rounded-xl p-5">
                                <p class="text-sm text-gray-500">
                                    {{ ucfirst(str_replace('_', ' ', $status)) }}
                                </p>
                                <p class="text-2xl font-bold text-gray-800 mt-2">
                                    {{ $departmentTasksByStatus[$status] ?? 0 }}
                                </p>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-10">
                        <h4 class="text-lg font-bold text-gray-800 mb-4">
                            Overdue Tasks
                        </h4>

                        <div class="overflow-x-auto border rounded-xl">
                            <table class="w-full text-left">
                                <thead style="background-color: #FEF2F2;">
                                    <tr>
                                        <th class="p-4 text-sm">Task</th>
                                        <th class="p-4 text-sm">Assigned To</th>
                                        <th class="p-4 text-sm">Due Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($overdueTasks as $task)
                                        <tr class="border-t">
                                            <td class="p-4 text-sm font-medium text-gray-800">
                                                {{ $task->title }}
                                            </td>
                                            <td class="p-4 text-sm text-gray-600">
                                                {{ $task->assignee->name ?? 'Not assigned' }}
                                            </td>
                                            <td class="p-4 text-sm font-semibold text-red-600">
                                                {{ $task->due_date->format('Y-m-d') }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="p-5 text-center text-gray-500">
                                                No overdue tasks.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="mt-10">
                        <h4 class="text-lg font-bold text-gray-800 mb-4">
                            Most Productive Employees This Month
                        </h4>

                        <div class="overflow-x-auto border rounded-xl">
                            <table class="w-full text-left">
                                <thead style="background-color: #ECFDF5;">
                                    <tr>
                                        <th class="p-4 text-sm">Employee</th>
                                        <th class="p-4 text-sm">Completed Tasks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($productiveEmployees as $employee)
                                        <tr class="border-t">
                                            <td class="p-4 text-sm text-gray-700">
                                                {{ $employee->assignee->name ?? 'Unknown' }}
                                            </td>
                                            <td class="p-4 text-sm font-bold text-green-700">
                                                {{ $employee->completed_tasks }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="2" class="p-5 text-center text-gray-500">
                                                No completed tasks this month.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                {{-- EMPLOYEE DASHBOARD --}}
                @else

                    <div class="mb-8">
                        <h3 class="text-xl font-bold text-gray-800">
                            My Dashboard
                        </h3>
                        <p class="text-sm text-gray-500 mt-1">
                            Track your tasks and upcoming deadlines.
                        </p>
                    </div>

                    <h4 class="text-lg font-bold text-gray-800 mb-4">
                        My Tasks by Status
                    </h4>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        @foreach (['pending', 'in_progress', 'completed'] as $status)
                            <div class="border rounded-xl p-5">
                                <p class="text-sm text-gray-500">
                                    {{ ucfirst(str_replace('_', ' ', $status)) }}
                                </p>
                                <p class="text-2xl font-bold text-gray-800 mt-2">
                                    {{ $myTasksByStatus[$status] ?? 0 }}
                                </p>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-10">
                        <h4 class="text-lg font-bold text-gray-800 mb-4">
                            Tasks Due in the Next 3 Days
                        </h4>

                        <div class="overflow-x-auto border rounded-xl">
                            <table class="w-full text-left">
                                <thead style="background-color: #FFF7ED;">
                                    <tr>
                                        <th class="p-4 text-sm">Task</th>
                                        <th class="p-4 text-sm">Due Date</th>
                                        <th class="p-4 text-sm">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($upcomingTasks as $task)
                                        <tr class="border-t">
                                            <td class="p-4 text-sm font-medium text-gray-800">
                                                <a href="{{ route('tasks.show', $task) }}"
                                                   class="text-indigo-600 hover:underline">
                                                    {{ $task->title }}
                                                </a>
                                            </td>
                                            <td class="p-4 text-sm text-gray-600">
                                                {{ $task->due_date->format('Y-m-d') }}
                                            </td>
                                            <td class="p-4 text-sm text-gray-600">
                                                {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="p-5 text-center text-gray-500">
                                                No upcoming tasks in the next 3 days.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="mt-10">
                        <h4 class="text-lg font-bold text-gray-800 mb-4">
                            Latest Notifications
                        </h4>

                        <div class="space-y-3">
                            @forelse ($latestNotifications as $notification)
                                <div class="border rounded-xl p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                    <div>
                                        <p class="font-medium text-gray-800">
                                            {{ $notification->data['message'] ?? $notification->data['task_title'] ?? 'New notification' }}
                                        </p>
                                        <p class="text-xs text-gray-500 mt-1">
                                            {{ $notification->created_at->diffForHumans() }}
                                        </p>
                                    </div>

                                    @if (!empty($notification->data['url']))
                                        <a href="{{ $notification->data['url'] }}"
                                           class="text-sm font-semibold text-indigo-600 hover:underline">
                                            Open
                                        </a>
                                    @endif
                                </div>
                            @empty
                                <p class="text-gray-500 border rounded-xl p-5 text-center">
                                    No notifications yet.
                                </p>
                            @endforelse
                        </div>
                    </div>

                @endif

            </div>
        </div>
    </div>
</x-app-layout>