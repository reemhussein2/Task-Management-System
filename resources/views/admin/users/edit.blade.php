<x-app-layout>
    <div class="max-w-3xl mx-auto p-6">
        @if (session('error'))
            <div style="background-color: #fee2e2; color: #991b1b; padding: 12px; margin-bottom: 16px; border-radius: 6px;">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.users.update', $user) }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label>Name</label>
                <input type="text" name="name"
                    value="{{ old('name', $user->name) }}"
                    class="w-full border rounded p-2" required>
                @error('name') <p class="text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label>Email</label>
                <input type="email" name="email"
                    value="{{ old('email', $user->email) }}"
                    class="w-full border rounded p-2" required>
                @error('email') <p class="text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label>New Password (leave empty to keep current password)</label>
                <input type="password" name="password"
                    class="w-full border rounded p-2">
                @error('password') <p class="text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label>Confirm New Password</label>
                <input type="password" name="password_confirmation"
                    class="w-full border rounded p-2">
            </div>

            <div class="mb-4">
                <label>Role</label>
                <select name="role" class="w-full border rounded p-2" required>
                    @foreach (['admin', 'manager', 'employee'] as $role)
                        <option value="{{ $role }}"
                            {{ old('role', $user->role->value) === $role ? 'selected' : '' }}>
                            {{ ucfirst($role) }}
                        </option>
                    @endforeach
                </select>
                @error('role') <p class="text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label>Department</label>
                <select name="department_id" class="w-full border rounded p-2">
                    <option value="">No Department</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}"
                            {{ old('department_id', $user->department_id) == $department->id ? 'selected' : '' }}>
                            {{ $department->name }}
                        </option>
                    @endforeach
                </select>
                @error('department_id') <p class="text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label>Phone</label>
                <input type="text" name="phone"
                    value="{{ old('phone', $user->phone) }}"
                    class="w-full border rounded p-2">
            </div>

            <div class="mb-4">
                <input type="hidden" name="is_active" value="0">
                <label>
                    <input type="checkbox" name="is_active" value="1"
                        {{ old('is_active', $user->is_active) ? 'checked' : '' }}>
                    Active
                </label>
            </div>

            <button type="submit"
                style="background-color: #2563eb; color: white; padding: 10px 18px; border-radius: 6px; border: none; cursor: pointer;">
                Update User
            </button>

            <a href="{{ route('admin.users.index') }}" class="ml-3">Cancel</a>
        </form>
    </div>
</x-app-layout>