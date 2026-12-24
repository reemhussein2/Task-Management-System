<x-app-layout>
    <div style="max-width: 1250px; margin: 40px auto; padding: 0 24px;">

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <div>
                <h1 style="font-size: 28px; font-weight: 700; color: #1e293b;">
                    Departments
                </h1>
                <p style="color: #64748b; margin-top: 6px;">
                    Manage company departments
                </p>
            </div>

            <a href="{{ route('admin.departments.create') }}"
               style="background: #2563eb; color: white; padding: 12px 22px; border-radius: 8px; text-decoration: none; font-weight: 600;">
                + Add Department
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

            <form method="GET" action="{{ route('admin.departments.index') }}"
                  style="display: flex; gap: 12px; margin-bottom: 25px; flex-wrap: wrap;">

                <select name="company_id"
                        style="padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; min-width: 220px;">
                    <option value="">All Companies</option>
                    @foreach ($companies as $company)
                        <option value="{{ $company->id }}"
                            {{ request('company_id') == $company->id ? 'selected' : '' }}>
                            {{ $company->name }}
                        </option>
                    @endforeach
                </select>

                <button type="submit"
                        style="background: #334155; color: white; padding: 12px 24px; border: none; border-radius: 8px; cursor: pointer;">
                    Filter
                </button>
            </form>

            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; min-width: 650px;">
                    <thead>
                        <tr style="background: #f1f5f9; text-align: left; color: #475569;">
                            <th style="padding: 16px;">Department</th>
                            <th style="padding: 16px;">Company</th>
                            <th style="padding: 16px; text-align: center;">Employees</th>
                            <th style="padding: 16px; text-align: center;">Tasks</th>
                            <th style="padding: 16px; text-align: center;">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($departments as $department)
                            <tr style="border-bottom: 1px solid #e2e8f0; color: #334155;">
                                <td style="padding: 18px 16px; font-weight: 600;">
                                    {{ $department->name }}
                                </td>

                                <td style="padding: 18px 16px;">
                                    {{ $department->company->name }}
                                </td>

                                <td style="padding: 18px 16px; text-align: center;">
                                    {{ $department->users_count }}
                                </td>

                                <td style="padding: 18px 16px; text-align: center;">
                                    {{ $department->tasks_count }}
                                </td>

                                <td style="padding: 18px 16px; text-align: center;">
                                    <a href="{{ route('admin.departments.show', $department) }}"
                                       style="color: #2563eb; text-decoration: none; font-weight: 600;">
                                        View
                                    </a>

                                    <a href="{{ route('admin.departments.edit', $department) }}"
                                       style="color: #15803d; text-decoration: none; font-weight: 600; margin-left: 10px;">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          action="{{ route('admin.departments.destroy', $department) }}"
                                          style="display: inline;"
                                          onsubmit="return confirm('Are you sure you want to delete this department?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                style="color: #dc2626; background: none; border: none; cursor: pointer; font-weight: 600; margin-left: 10px;">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="padding: 40px; text-align: center; color: #64748b;">
                                    No departments found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 25px;">
                {{ $departments->links() }}
            </div>

        </div>
    </div>
</x-app-layout>