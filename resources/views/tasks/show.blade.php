<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Task Details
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

                <h3 class="text-xl font-bold mb-6">
                    {{ $task->title }}
                </h3>

                <!-- Task Details -->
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

                <!-- Activity Timeline -->
<div class="mt-8 border-t pt-6">
    <h4 class="font-bold text-lg mb-4">Activity Timeline</h4>

    @forelse ($task->activities->sortByDesc('created_at') as $activity)
        <div class="mb-4 p-4 rounded"
             style="background-color: #F9FAFB;">

            <p class="font-semibold">
                {{ $activity->user->name ?? 'Unknown User' }}
            </p>

            <p class="mt-1">
                {{ ucfirst($activity->action) }}
            </p>

            <p class="text-sm text-gray-500 mt-2">
                {{ $activity->created_at->format('Y-m-d H:i') }}
            </p>

            @if ($activity->old_value)
                <p class="text-sm mt-2">
                    <strong>Old Value:</strong>
                    {{ $activity->old_value }}
                </p>
            @endif

            @if ($activity->new_value)
                <p class="text-sm mt-1">
                    <strong>New Value:</strong>
                    {{ $activity->new_value }}
                </p>
            @endif
        </div>
    @empty
        <p class="text-gray-500">No activities yet.</p>
    @endforelse
</div>

                <!-- Comments -->
                <div class="mt-8 border-t pt-6">
                    <h4 class="font-bold text-lg mb-4">Comments</h4>

                    @forelse ($task->comments as $comment)
                        <div class="mb-4 p-4 rounded"
                             style="background-color: #F9FAFB;">

                            <p class="font-semibold">
                                {{ $comment->user->name }}
                            </p>

                            <p class="mt-2">
                                {{ $comment->body }}
                            </p>

                            <p class="text-sm text-gray-500 mt-2">
                                {{ $comment->created_at->format('Y-m-d H:i') }}
                            </p>

                            @can('delete', $comment)
                                <form action="{{ route('comments.destroy', $comment) }}"
                                      method="POST"
                                      class="mt-2"
                                      onsubmit="return confirm('Are you sure you want to delete this comment?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="text-red-600 font-semibold">
                                        Delete
                                    </button>
                                </form>
                            @endcan
                        </div>
                    @empty
                        <p class="text-gray-500">No comments yet.</p>
                    @endforelse

                    @can('comment', $task)
                        <form action="{{ route('tasks.comments.store', $task) }}"
                              method="POST"
                              class="mt-6">
                            @csrf

                            <label for="body" class="block font-medium mb-2">
                                Add a Comment
                            </label>

                            <textarea name="body"
                                      id="body"
                                      rows="3"
                                      class="w-full border-gray-300 rounded-md shadow-sm"
                                      required>{{ old('body') }}</textarea>

                            @error('body')
                                <p class="text-red-600 text-sm mt-1">
                                    {{ $message }}
                                </p>
                            @enderror

                            <button type="submit"
                                    class="mt-3"
                                    style="background-color: #4F46E5;
                                           color: white;
                                           padding: 10px 18px;
                                           border-radius: 8px;">
                                Add Comment
                            </button>
                        </form>
                    @endcan
                </div>

                <!-- Actions -->
                <div class="mt-6 flex gap-4 items-center">

                    @can('update', $task)
                        <a href="{{ route('tasks.edit', $task) }}"
                           class="text-blue-600 font-semibold hover:underline">
                            Edit
                        </a>
                    @endcan

                    @can('delete', $task)
                        <form action="{{ route('tasks.destroy', $task) }}"
                              method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this task?');">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="text-red-600 font-semibold">
                                Delete
                            </button>
                        </form>
                    @endcan

                
                </div>

                <!-- Update Task Status (Last Section) -->
                @can('changeStatus', $task)
                    <div class="mt-8 border-t pt-6">
                        <h4 class="font-bold mb-3">Update Task Status</h4>

                        <form action="{{ route('tasks.updateStatus', $task) }}"
                              method="POST">
                            @csrf
                            @method('PATCH')

                            <div class="mb-4">
                                <label for="status" class="block font-medium mb-2">
                                    Status
                                </label>

                                <select name="status" id="status"
                                        class="border-gray-300 rounded-md shadow-sm w-full"
                                        required>
                                    <option value="pending"
                                        {{ $task->status === 'pending' ? 'selected' : '' }}>
                                        Pending
                                    </option>

                                    <option value="in_progress"
                                        {{ $task->status === 'in_progress' ? 'selected' : '' }}>
                                        In Progress
                                    </option>

                                    <option value="completed"
                                        {{ $task->status === 'completed' ? 'selected' : '' }}>
                                        Completed
                                    </option>
                                </select>
                            </div>

                            <button type="submit"
                                    style="background-color: #4F46E5;
                                           color: white;
                                           padding: 10px 18px;
                                           border-radius: 8px;
                                           font-weight: 600;">
                                Update Status
                            </button>
                        </form>
                    </div>
                @endcan

                <!-- Back to Tasks -->
<div class="mt-6">
    <a href="{{ route('tasks.index') }}"
       class="text-gray-600 hover:underline">
        Back to Tasks
    </a>
</div>


            </div>
        </div>
    </div>
</x-app-layout>