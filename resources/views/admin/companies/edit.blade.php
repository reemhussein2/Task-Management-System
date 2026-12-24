<x-app-layout>
    <div class="max-w-3xl mx-auto py-8 px-4">

        <h2 class="text-2xl font-bold mb-6">Edit Company</h2>

        <form method="POST" action="{{ route('admin.companies.update', $company) }}">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block mb-2">Company Name</label>
                <input type="text" name="name"
                       value="{{ old('name', $company->name) }}"
                       class="w-full border rounded px-3 py-2">

                @error('name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-2">Address</label>
                <input type="text" name="address"
                       value="{{ old('address', $company->address) }}"
                       class="w-full border rounded px-3 py-2">

                @error('address')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-2">Phone</label>
                <input type="text" name="phone"
                       value="{{ old('phone', $company->phone) }}"
                       class="w-full border rounded px-3 py-2">

                @error('phone')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block mb-2">Email</label>
                <input type="email" name="email"
                       value="{{ old('email', $company->email) }}"
                       class="w-full border rounded px-3 py-2">

                @error('email')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-3">
                <button type="submit"
                        class="bg-blue-600 text-white px-5 py-2 rounded">
                    Update Company
                </button>

                <a href="{{ route('admin.companies.index') }}"
                   class="bg-gray-200 px-5 py-2 rounded">
                    Cancel
                </a>
            </div>
        </form>

    </div>
</x-app-layout>