<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Deleted Tasks
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                @if (session('success'))
                    <div class="mb-4 p-3 rounded"
                         style="background-color: #DCFCE7; color: #166534;">
                        {{ session('success') }}
                    </div>
                @endif

                <h3 class="text-lg font-bold mb-6">
                    Trash
                </h3>

                @forelse ($tasks as $task)
                    <div class="border rounded-lg p-4 mb-4">

                        <h4 class="font-bold text-lg">
                            {{ $task->title }}
                        </h4>

                        <p class="text-sm text-gray-600 mt-2">
                            Department: {{ $task->department->name ?? 'N/A' }}
                        </p>

                        <p class="text-sm text-gray-600">
                            Assigned To: {{ $task->assignee->name ?? 'Not assigned' }}
                        </p>

                        <p class="text-sm text-gray-600">
                            Deleted At: {{ $task->deleted_at->format('Y-m-d H:i') }}
                        </p>

                        <div class="flex gap-4 mt-4">

                            <form action="{{ route('tasks.restore', $task->id) }}"
                                  method="POST">
                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                        class="text-green-600 font-semibold hover:underline">
                                    Restore
                                </button>
                            </form>

                            <form action="{{ route('tasks.forceDelete', $task->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Are you sure you want to permanently delete this task?');">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="text-red-600 font-semibold hover:underline">
                                    Delete Permanently
                                </button>
                            </form>

                        </div>
                    </div>
                @empty
                    <p class="text-gray-500">
                        No deleted tasks found.
                    </p>
                @endforelse

                <div class="mt-6">
                    {{ $tasks->links() }}
                </div>

                <div class="mt-6">
                    <a href="{{ route('tasks.index') }}"
                       class="text-blue-600 hover:underline">
                        Back to Tasks
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>