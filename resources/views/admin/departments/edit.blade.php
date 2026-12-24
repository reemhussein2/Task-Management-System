<x-app-layout>
    <div style="max-width: 800px; margin: 40px auto; padding: 0 24px;">

        <h1 style="font-size: 28px; font-weight: 700; color: #1e293b; margin-bottom: 25px;">
            Edit Department
        </h1>

        <div style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 30px;">

            <form method="POST" action="{{ route('admin.departments.update', $department) }}">
                @csrf
                @method('PUT')

                <div style="margin-bottom: 20px;">
                    <label for="company_id">Company</label>

                    <select id="company_id" name="company_id"
                            style="display: block; width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; margin-top: 8px;">
                        <option value="">Select Company</option>

                        @foreach ($companies as $company)
                            <option value="{{ $company->id }}"
                                {{ old('company_id', $department->company_id) == $company->id ? 'selected' : '' }}>
                                {{ $company->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('company_id')
                        <p style="color: red; margin-top: 5px;">{{ $message }}</p>
                    @enderror
                </div>

                <div style="margin-bottom: 20px;">
                    <label for="name">Department Name</label>

                    <input type="text" id="name" name="name"
                           value="{{ old('name', $department->name) }}"
                           style="display: block; width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; margin-top: 8px;">

                    @error('name')
                        <p style="color: red; margin-top: 5px;">{{ $message }}</p>
                    @enderror
                </div>

                <div style="margin-bottom: 25px;">
                    <label for="description">Description</label>

                    <textarea id="description" name="description" rows="4"
                              style="display: block; width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; margin-top: 8px;">{{ old('description', $department->description) }}</textarea>

                    @error('description')
                        <p style="color: red; margin-top: 5px;">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                        style="background: #2563eb; color: white; padding: 12px 24px; border: none; border-radius: 8px; cursor: pointer;">
                    Update Department
                </button>

                <a href="{{ route('admin.departments.index') }}"
                   style="margin-left: 12px; color: #475569; text-decoration: none;">
                    Cancel
                </a>
            </form>

        </div>
    </div>
</x-app-layout>