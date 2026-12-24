<x-app-layout>
    <div class="max-w-3xl mx-auto p-6">
        <h2 class="text-2xl font-bold mb-6">User Details</h2>

        <div class="bg-white shadow rounded-lg p-6 space-y-4">
            <p><strong>Name:</strong> {{ $user->name }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>Role:</strong> {{ ucfirst($user->role->value) }}</p>
            <p><strong>Department:</strong> {{ $user->department->name ?? 'Not assigned' }}</p>
            <p><strong>Phone:</strong> {{ $user->phone ?? 'Not provided' }}</p>
            <p>
                <strong>Status:</strong>
                {{ $user->is_active ? 'Active' : 'Inactive' }}
            </p>
            <p><strong>Created At:</strong> {{ $user->created_at->format('Y-m-d') }}</p>
        </div>

        <div class="mt-6">
            <a href="{{ route('admin.users.edit', $user) }}"
               style="background-color: #2563eb; color: white; padding: 10px 18px; border-radius: 6px; text-decoration: none; display: inline-block;">
                Edit User
            </a>

            <a href="{{ route('admin.users.index') }}" class="ml-3">
                Back to Users
            </a>
        </div>
    </div>
</x-app-layout>