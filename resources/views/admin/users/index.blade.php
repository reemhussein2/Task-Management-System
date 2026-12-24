<x-app-layout>
    <div style="max-width: 1250px; margin: 40px auto; padding: 0 24px;">

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <div>
                <h1 style="font-size: 28px; font-weight: 700; color: #1e293b;">
                    Users Management
                </h1>
                <p style="color: #64748b; margin-top: 6px;">
                    Manage system users and their roles
                </p>
            </div>

            <a href="{{ route('admin.users.create') }}"
               style="background: #2563eb; color: white; padding: 12px 22px; border-radius: 8px; text-decoration: none; font-weight: 600;">
                + Add User
            </a>
        </div>

        @if (session('success'))
            <div style="background: #dcfce7; color: #166534; padding: 14px; border-radius: 8px; margin-bottom: 20px;">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div style="background: #fee2e2; color: #991b1b; padding: 14px; border-radius: 8px; margin-bottom: 20px;">
                {{ session('error') }}
            </div>
        @endif

        <div style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px;">

            <form method="GET"
                  action="{{ route('admin.users.index') }}"
                  style="display: flex; gap: 12px; margin-bottom: 25px; flex-wrap: wrap;">

                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Search by name or email"
                       style="padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; flex: 1; min-width: 220px;">

                <select name="role"
                        style="padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; min-width: 180px;">
                    <option value="">All Roles</option>
                    <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="manager" {{ request('role') == 'manager' ? 'selected' : '' }}>Manager</option>
                    <option value="employee" {{ request('role') == 'employee' ? 'selected' : '' }}>Employee</option>
                </select>

                <button type="submit"
                        style="background: #334155; color: white; padding: 12px 24px; border: none; border-radius: 8px; cursor: pointer;">
                    Search / Filter
                </button>
            </form>

            <div style="overflow-x: auto;">

                <table style="width: 100%; border-collapse: collapse; min-width: 850px;">

                    <thead>
                        <tr style="background: #f1f5f9; text-align: left; color: #475569;">
                            <th style="padding: 16px;">Name</th>
                            <th style="padding: 16px;">Email</th>
                            <th style="padding: 16px;">Role</th>
                            <th style="padding: 16px;">Department</th>
                            <th style="padding: 16px;">Status</th>
                            <th style="padding: 16px; text-align: center;">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($users as $user)

                            <tr style="border-bottom: 1px solid #e2e8f0; color: #334155;">

                                <td style="padding: 18px 16px; font-weight: 600;">
                                    {{ $user->name }}
                                </td>

                                <td style="padding: 18px 16px;">
                                    {{ $user->email }}
                                </td>

                                <td style="padding: 18px 16px;">
                                    {{ $user->role->value }}
                                </td>

                                <td style="padding: 18px 16px;">
                                    {{ $user->department->name ?? 'Not assigned' }}
                                </td>

                                <td style="padding: 18px 16px;">
                                    @if ($user->is_active)
                                        <span style="color: #15803d; font-weight: 600;">
                                            Active
                                        </span>
                                    @else
                                        <span style="color: #dc2626; font-weight: 600;">
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                <td style="padding: 18px 16px; text-align: center; white-space: nowrap;">

                                    <a href="{{ route('admin.users.show', $user) }}"
                                       style="display: inline-block; background-color: #2563eb; color: white; padding: 7px 14px; border-radius: 6px; text-decoration: none; font-weight: 600;">
                                        View
                                    </a>

                                    <a href="{{ route('admin.users.edit', $user) }}"
                                       style="display: inline-block; background-color: #15803d; color: white; padding: 7px 14px; border-radius: 6px; text-decoration: none; font-weight: 600; margin-left: 5px;">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          action="{{ route('admin.users.destroy', $user) }}"
                                          style="display: inline;"
                                          onsubmit="return confirm('Are you sure you want to delete this user?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                style="display: inline-block; background-color: #dc2626; color: white; border: none; padding: 7px 14px; border-radius: 6px; cursor: pointer; font-weight: 600; margin-left: 5px;">
                                            Delete
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6"
                                    style="padding: 40px; text-align: center; color: #64748b;">
                                    No users found.
                                </td>
                            </tr>

                        @endforelse
                    </tbody>

                </table>

            </div>

            <div style="margin-top: 25px;">
                {{ $users->links() }}
            </div>

        </div>
    </div>
</x-app-layout>