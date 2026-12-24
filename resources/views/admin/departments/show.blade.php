<x-app-layout>
    <div style="max-width: 900px; margin: 40px auto; padding: 0 24px;">

        <h1 style="font-size: 28px; font-weight: 700; color: #1e293b; margin-bottom: 25px;">
            Department Details
        </h1>

        <div style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 30px;">

            <div style="margin-bottom: 20px;">
                <strong>Department Name:</strong>
                <p style="color: #475569; margin-top: 6px;">
                    {{ $department->name }}
                </p>
            </div>

            <div style="margin-bottom: 20px;">
                <strong>Company:</strong>
                <p style="color: #475569; margin-top: 6px;">
                    {{ $department->company->name }}
                </p>
            </div>

            <div style="margin-bottom: 20px;">
                <strong>Description:</strong>
                <p style="color: #475569; margin-top: 6px;">
                    {{ $department->description ?: 'No description available.' }}
                </p>
            </div>

            <div style="display: flex; gap: 30px; margin: 25px 0;">

                <div style="background: #eff6ff; padding: 20px; border-radius: 8px; flex: 1;">
                    <strong>Employees</strong>
                    <p style="font-size: 26px; font-weight: 700; color: #2563eb; margin-top: 8px;">
                        {{ $department->users_count }}
                    </p>
                </div>

                <div style="background: #f0fdf4; padding: 20px; border-radius: 8px; flex: 1;">
                    <strong>Tasks</strong>
                    <p style="font-size: 26px; font-weight: 700; color: #15803d; margin-top: 8px;">
                        {{ $department->tasks_count }}
                    </p>
                </div>

            </div>

            <a href="{{ route('admin.departments.edit', $department) }}"
               style="background: #15803d; color: white; padding: 11px 20px; border-radius: 8px; text-decoration: none;">
                Edit Department
            </a>

            <a href="{{ route('admin.departments.index') }}"
               style="margin-left: 12px; color: #475569; text-decoration: none;">
                Back to Departments
            </a>

        </div>
    </div>
</x-app-layout>