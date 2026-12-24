<x-app-layout>
<div style="max-width: 800px; margin: 30px auto; padding: 25px;">

    <h2>Create New Task</h2>

    @if ($errors->any())
        <div style="background: #fee2e2; color: #991b1b; padding: 12px; margin-bottom: 15px; border-radius: 6px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf

        <div style="margin-bottom: 15px;">
            <label>Task Title</label>
            <input type="text" name="title" value="{{ old('title') }}" required
                style="width: 100%; padding: 10px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label>Description</label>
            <textarea name="description" rows="4"
                style="width: 100%; padding: 10px;">{{ old('description') }}</textarea>
        </div>

        <div style="margin-bottom: 15px;">
            <label>Department</label>
            <select name="department_id" required style="width: 100%; padding: 10px;">
                <option value="">Select Department</option>
                @foreach ($departments as $department)
                    <option value="{{ $department->id }}"
                        {{ old('department_id') == $department->id ? 'selected' : '' }}>
                        {{ $department->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom: 15px;">
            <label>Assign To</label>
            <select name="assigned_to" style="width: 100%; padding: 10px;">
                <option value="">Unassigned</option>
                @foreach ($employees as $employee)
                    <option value="{{ $employee->id }}"
                        {{ old('assigned_to') == $employee->id ? 'selected' : '' }}>
                        {{ $employee->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom: 15px;">
            <label>Priority</label>
            <select name="priority" required style="width: 100%; padding: 10px;">
                <option value="low">Low</option>
                <option value="medium" selected>Medium</option>
                <option value="high">High</option>
            </select>
        </div>

        <div style="margin-bottom: 15px;">
            <label>Status</label>
            <select name="status" required style="width: 100%; padding: 10px;">
                <option value="pending" selected>Pending</option>
                <option value="in_progress">In Progress</option>
                <option value="completed">Completed</option>
            </select>
        </div>

        <div style="margin-bottom: 20px;">
            <label>Due Date</label>
            <input type="date" name="due_date" value="{{ old('due_date') }}"
                style="width: 100%; padding: 10px;">
        </div>

        <button type="submit"
            style="background: #2563eb; color: white; padding: 10px 25px; border: none; border-radius: 6px; cursor: pointer;">
            Create Task
        </button>

        <a href="{{ route('tasks.index') }}" style="margin-left: 10px;">
            Cancel
        </a>

    </form>
</div>
</x-app-layout>