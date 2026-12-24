<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tasks
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <h3 class="text-lg font-bold mb-6">Task List</h3>

                @can('create', \App\Models\Task::class)
                    <div style="margin-bottom: 25px;">
                        <a href="{{ route('tasks.create') }}"
                           style="background-color: #4F46E5;
                                  color: white;
                                  padding: 11px 20px;
                                  border-radius: 8px;
                                  display: inline-block;
                                  text-decoration: none;
                                  font-weight: 600;">
                            + Create New Task
                        </a>
                    </div>
                @endcan

                <!-- Search and Filters -->
                <form action="{{ route('tasks.index') }}" method="GET"
                      class="mb-6 p-4 rounded-lg"
                      style="background-color: #F9FAFB;">

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                        <div>
                            <label class="block font-semibold mb-2">Search</label>
                            <input type="text"
                                   name="search"
                                   value="{{ $filters['search'] ?? '' }}"
                                   placeholder="Search by title or description..."
                                   class="w-full border-gray-300 rounded-md">
                        </div>

                        <div>
                            <label class="block font-semibold mb-2">Status</label>
                            <select name="status"
                                    class="w-full border-gray-300 rounded-md">
                                <option value="">All Statuses</option>
                                <option value="pending" @selected(($filters['status'] ?? '') == 'pending')>
                                    Pending
                                </option>
                                <option value="in_progress" @selected(($filters['status'] ?? '') == 'in_progress')>
                                    In Progress
                                </option>
                                <option value="completed" @selected(($filters['status'] ?? '') == 'completed')>
                                    Completed
                                </option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-semibold mb-2">Priority</label>
                            <select name="priority"
                                    class="w-full border-gray-300 rounded-md">
                                <option value="">All Priorities</option>
                                <option value="low" @selected(($filters['priority'] ?? '') == 'low')>
                                    Low
                                </option>
                                <option value="medium" @selected(($filters['priority'] ?? '') == 'medium')>
                                    Medium
                                </option>
                                <option value="high" @selected(($filters['priority'] ?? '') == 'high')>
                                    High
                                </option>
                            </select>
                        </div>

                        @if(auth()->user()->isAdmin())
                            <div>
                                <label class="block font-semibold mb-2">Department</label>
                                <select name="department_id"
                                        class="w-full border-gray-300 rounded-md">
                                    <option value="">All Departments</option>

                                    @foreach($departments as $department)
                                        <option value="{{ $department->id }}"
                                            @selected(($filters['department_id'] ?? '') == $department->id)>
                                            {{ $department->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div>
                            <label class="block font-semibold mb-2">Sort By</label>
                            <select name="sort"
                                    class="w-full border-gray-300 rounded-md">
                                <option value="created_at" @selected(($filters['sort'] ?? 'created_at') == 'created_at')>
                                    Created Date
                                </option>
                                <option value="title" @selected(($filters['sort'] ?? '') == 'title')>
                                    Title
                                </option>
                                <option value="due_date" @selected(($filters['sort'] ?? '') == 'due_date')>
                                    Due Date
                                </option>
                                <option value="priority" @selected(($filters['sort'] ?? '') == 'priority')>
                                    Priority
                                </option>
                                <option value="status" @selected(($filters['sort'] ?? '') == 'status')>
                                    Status
                                </option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-semibold mb-2">Direction</label>
                            <select name="direction"
                                    class="w-full border-gray-300 rounded-md">
                                <option value="desc" @selected(($filters['direction'] ?? 'desc') == 'desc')>
                                    Descending
                                </option>
                                <option value="asc" @selected(($filters['direction'] ?? '') == 'asc')>
                                    Ascending
                                </option>
                            </select>
                        </div>

                    </div>

                    <div class="flex gap-3 mt-4">
                        <button type="submit"
                                class="px-5 py-2 rounded-md text-white font-semibold"
                                style="background-color: #4F46E5;">
                            Apply Filters
                        </button>

                        <a href="{{ route('tasks.index') }}"
                           class="px-5 py-2 rounded-md font-semibold"
                           style="background-color: #E5E7EB; color: #374151;">
                            Reset
                        </a>
                    </div>
                </form>

                <!-- Tasks Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr style="background-color: #F5F3FF; border-bottom: 2px solid #E5E7EB;">
                                <th class="p-3">Title</th>
                                <th class="p-3">Status</th>
                                <th class="p-3">Priority</th>
                                <th class="p-3">Due Date</th>
                                <th class="p-3">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($tasks as $task)
                                <tr style="border-bottom: 1px solid #E5E7EB;">

                                    <td class="p-3">{{ $task->title }}</td>

                                    <td class="p-3">{{ $task->status }}</td>

                                    <td class="p-3">{{ $task->priority }}</td>

                                    <td class="p-3">
                                        {{ $task->due_date }}
                                    </td>

                                    <td class="p-3">
                                        <a href="{{ route('tasks.show', $task) }}"
                                           style="color: #4F46E5; margin-right: 8px;">
                                            View
                                        </a>

                                        @can('update', $task)
                                            <a href="{{ route('tasks.edit', $task) }}"
                                               style="color: #059669; margin: 0 8px;">
                                                Edit
                                            </a>
                                        @endcan

                                        @can('delete', $task)
                                            <form action="{{ route('tasks.destroy', $task) }}"
                                                  method="POST"
                                                  style="display: inline;"
                                                  onsubmit="return confirm('Are you sure you want to delete this task?');">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        style="background: none;
                                                               border: none;
                                                               color: #DC2626;
                                                               cursor: pointer;">
                                                    Delete
                                                </button>
                                            </form>
                                        @endcan
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="5" class="p-3 text-center text-gray-500">
                                        No tasks found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $tasks->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>