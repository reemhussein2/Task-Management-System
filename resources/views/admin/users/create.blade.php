<x-app-layout>
    <div class="max-w-3xl mx-auto p-6">
        <h2 class="text-2xl font-bold mb-6">Add New User</h2>

        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf

            <div class="mb-4">
                <label>Name</label>
                <input type="text" name="name" value="{{ old('name') }}"
                    class="w-full border rounded p-2" required>
                @error('name') <p class="text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                    class="w-full border rounded p-2" required>
                @error('email') <p class="text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label>Password</label>
                <input type="password" name="password"
                    class="w-full border rounded p-2" required>
                @error('password') <p class="text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label>Confirm Password</label>
                <input type="password" name="password_confirmation"
                    class="w-full border rounded p-2" required>
            </div>

            <div class="mb-4">
                <label>Role</label>
                <select name="role" class="w-full border rounded p-2" required>
                    <option value="">Select Role</option>
                    <option value="admin">Admin</option>
                    <option value="manager">Manager</option>
                    <option value="employee">Employee</option>
                </select>
                @error('role') <p class="text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label>Department</label>
                <select name="department_id" class="w-full border rounded p-2">
                    <option value="">No Department</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}">
                            {{ $department->name }}
                        </option>
                    @endforeach
                </select>
                @error('department_id') <p class="text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label>Phone</label>
                <input type="text" name="phone" value="{{ old('phone') }}"
                    class="w-full border rounded p-2">
            </div>

            <div class="mb-4">
                <input type="hidden" name="is_active" value="0">
                <label>
                    <input type="checkbox" name="is_active" value="1" checked>
                    Active
                </label>
            </div>

            <button type="submit"
            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700"
            style="background-color: #2563eb; color: white;">
                Create User
            </button>

            <a href="{{ route('admin.users.index') }}" class="ml-3">
                Cancel
            </a>
        </form>
    </div>
</x-app-layout>