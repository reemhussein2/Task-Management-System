<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Notifications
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

                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-bold">
                        All Notifications
                    </h3>

                    @if (auth()->user()->unreadNotifications->count() > 0)
                        <form action="{{ route('notifications.readAll') }}"
                              method="POST">
                            @csrf
                            @method('PATCH')

                            <button type="submit"
                                    class="text-blue-600 font-semibold hover:underline">
                                Mark All as Read
                            </button>
                        </form>
                    @endif
                </div>

                @forelse ($notifications as $notification)
                    <div class="mb-4 p-4 rounded border"
                         style="background-color: {{ $notification->read_at ? '#FFFFFF' : '#EEF2FF' }};">

                        <p class="font-semibold">
                            {{ $notification->data['task_title'] ?? 'Task Notification' }}
                        </p>

                        <p class="mt-2">
                            {{ $notification->data['message'] ?? 'You have a new notification.' }}
                        </p>

                        <p class="text-sm text-gray-500 mt-2">
                            {{ $notification->created_at->format('Y-m-d H:i') }}
                        </p>

                        <div class="mt-3">
                            @if ($notification->read_at)
                                <a href="{{ $notification->data['url'] ?? route('notifications.index') }}"
                                   class="text-blue-600 hover:underline">
                                    Open
                                </a>
                            @else
                                <form action="{{ route('notifications.read', $notification->id) }}"
                                      method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                            class="text-blue-600 font-semibold hover:underline">
                                        Open Notification
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500">
                        No notifications yet.
                    </p>
                @endforelse

                <div class="mt-6">
                    {{ $notifications->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>