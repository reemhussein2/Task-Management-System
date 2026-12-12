<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                @if (auth()->user()->isAdmin())
                    <h3 class="text-lg font-bold mb-6">Admin Dashboard</h3>

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div class="p-4 bg-gray-100 rounded">
                            <p>Companies</p>
                            <h4 class="text-2xl font-bold">{{ $companiesCount }}</h4>
                        </div>

                        <div class="p-4 bg-gray-100 rounded">
                            <p>Departments</p>
                            <h4 class="text-2xl font-bold">{{ $departmentsCount }}</h4>
                        </div>

                        <div class="p-4 bg-gray-100 rounded">
                            <p>Users</p>
                            <h4 class="text-2xl font-bold">{{ $usersCount }}</h4>
                        </div>

                        <div class="p-4 bg-gray-100 rounded">
                            <p>Tasks</p>
                            <h4 class="text-2xl font-bold">{{ $tasksCount }}</h4>
                        </div>
                    </div>

                @elseif (auth()->user()->isManager())
                    <h3 class="text-lg font-bold mb-6">Manager Dashboard</h3>

                    <h4 class="font-semibold mb-3">Department Tasks by Status</h4>

                    @forelse ($departmentTasksByStatus as $status => $total)
                        <p class="mb-2">
                            {{ ucfirst($status) }}:
                            <strong>{{ $total }}</strong>
                        </p>
                    @empty
                        <p>No tasks found in your department.</p>
                    @endforelse

                    <div class="mt-6">
                        <p>Overdue Tasks:</p>
                        <h4 class="text-2xl font-bold">{{ $overdueTasksCount }}</h4>
                    </div>

                @else
                    <h3 class="text-lg font-bold mb-6">Employee Dashboard</h3>

                    <h4 class="font-semibold mb-3">My Tasks by Status</h4>

                    @forelse ($myTasksByStatus as $status => $total)
                        <p class="mb-2">
                            {{ ucfirst($status) }}:
                            <strong>{{ $total }}</strong>
                        </p>
                    @empty
                        <p>You have no tasks.</p>
                    @endforelse

                    <div class="mt-6">
                        <h4 class="font-semibold mb-2">Nearest Due Date</h4>

                        @if ($nearestDueTask)
                            <p>{{ $nearestDueTask->title }}</p>
                            <p>{{ $nearestDueTask->due_date }}</p>
                        @else
                            <p>No upcoming tasks.</p>
                        @endif
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>