<x-app-layout>
    <div class="max-w-3xl mx-auto py-8 px-4">

        <h2 class="text-2xl font-bold mb-6">Company Details</h2>

        <div class="bg-white shadow rounded p-6 space-y-4">

            <div>
                <span class="font-semibold">Company Name:</span>
                <span>{{ $company->name }}</span>
            </div>

            <div>
                <span class="font-semibold">Address:</span>
                <span>{{ $company->address ?? '-' }}</span>
            </div>

            <div>
                <span class="font-semibold">Phone:</span>
                <span>{{ $company->phone ?? '-' }}</span>
            </div>

            <div>
                <span class="font-semibold">Email:</span>
                <span>{{ $company->email ?? '-' }}</span>
            </div>

            <div>
                <span class="font-semibold">Departments:</span>
                <span>{{ $company->departments->count() }}</span>
            </div>

            <div>
                <span class="font-semibold">Created At:</span>
                <span>{{ $company->created_at->format('Y-m-d') }}</span>
            </div>

        </div>

        <div class="flex gap-3 mt-6">
            <a href="{{ route('admin.companies.edit', $company) }}"
               class="bg-blue-600 text-white px-5 py-2 rounded">
                Edit Company
            </a>

            <a href="{{ route('admin.companies.index') }}"
               class="bg-gray-200 px-5 py-2 rounded">
                Back to Companies
            </a>
        </div>

    </div>
</x-app-layout>