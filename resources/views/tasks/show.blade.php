<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Task Details
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <h3 class="text-xl font-bold mb-6">
                    {{ $task->title }}
                </h3>

                <div class="space-y-4">
                    <div>
                        <strong>Description:</strong>
                        <p>{{ $task->description ?? 'No description available.' }}</p>
                    </div>

                    <div>
                        <strong>Status:</strong>
                        <p>{{ $task->status }}</p>
                    </div>

                    <div>
                        <strong>Priority:</strong>
                        <p>{{ $task->priority }}</p>
                    </div>

                    <div>
                        <strong>Due Date:</strong>
                        <p>{{ $task->due_date ?? 'Not specified' }}</p>
                    </div>

                    <div>
                        <strong>Department:</strong>
                        <p>{{ $task->department->name ?? 'Not specified' }}</p>
                    </div>
                </div>

                <div class="mt-6 flex gap-4">

                    @can('update', $task)
                        <span class="text-blue-600 font-semibold">
                            Edit
                        </span>
                    @endcan

                    @can('delete', $task)
                        <span class="text-red-600 font-semibold">
                            Delete
                        </span>
                    @endcan

                    <a href="{{ route('tasks.index') }}"
                       class="text-gray-600 hover:underline">
                        Back to Tasks
                    </a>

                </div>

            </div>
        </div>
    </div>
</x-app-layout>