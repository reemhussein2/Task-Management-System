<x-app-layout>
    <div style="max-width: 1250px; margin: 40px auto; padding: 0 24px;">

        {{-- Page Header --}}
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px; margin-bottom: 30px;">

            <div>
                <h1 style="font-size: 28px; font-weight: 700; color: #1e293b;">
                    Companies
                </h1>

                <p style="color: #64748b; margin-top: 6px;">
                    Manage and organize your companies
                </p>
            </div>

            <a href="{{ route('admin.companies.create') }}"
               style="display: inline-block; background: #2563eb; color: white; padding: 12px 22px; border-radius: 8px; font-weight: 600; text-decoration: none;">
                + Add Company
            </a>
        </div>

        {{-- Messages --}}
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

        {{-- Main Content --}}
        <div style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">

            {{-- Search --}}
            <form method="GET"
                  action="{{ route('admin.companies.index') }}"
                  style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 25px;">

                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Search companies..."
                       style="flex: 1; min-width: 220px; max-width: 450px; padding: 12px 15px; border: 1px solid #cbd5e1; border-radius: 8px; outline: none;">

                <button type="submit"
                        style="background: #334155; color: white; padding: 12px 24px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600;">
                    Search
                </button>
            </form>

            {{-- Companies Table --}}
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; min-width: 750px;">

                    <thead>
                        <tr style="background: #f1f5f9; color: #475569; text-align: left;">
                            <th style="padding: 16px;">Company Name</th>
                            <th style="padding: 16px;">Address</th>
                            <th style="padding: 16px;">Phone</th>
                            <th style="padding: 16px;">Email</th>
                            <th style="padding: 16px; text-align: center;">Departments</th>
                            <th style="padding: 16px; text-align: center;">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($companies as $company)
                            <tr style="border-bottom: 1px solid #e2e8f0; color: #334155;">

                                <td style="padding: 18px 16px; font-weight: 600;">
                                    {{ $company->name }}
                                </td>

                                <td style="padding: 18px 16px;">
                                    {{ $company->address ?? '-' }}
                                </td>

                                <td style="padding: 18px 16px;">
                                    {{ $company->phone ?? '-' }}
                                </td>

                                <td style="padding: 18px 16px;">
                                    {{ $company->email ?? '-' }}
                                </td>

                                <td style="padding: 18px 16px; text-align: center;">
                                    <span style="background: #dbeafe; color: #1d4ed8; padding: 5px 12px; border-radius: 20px; font-weight: 600;">
                                        {{ $company->departments_count }}
                                    </span>
                                </td>

                                <td style="padding: 18px 16px;">
                                    <div style="display: flex; justify-content: center; align-items: center; gap: 12px;">

                                        <a href="{{ route('admin.companies.show', $company) }}"
                                           style="color: #2563eb; text-decoration: none; font-weight: 600;">
                                            View
                                        </a>

                                        <a href="{{ route('admin.companies.edit', $company) }}"
                                           style="color: #15803d; text-decoration: none; font-weight: 600;">
                                            Edit
                                        </a>

                                        <form method="POST"
                                              action="{{ route('admin.companies.destroy', $company) }}"
                                              onsubmit="return confirm('Are you sure you want to delete this company?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    style="color: #dc2626; background: none; border: none; cursor: pointer; font-weight: 600;">
                                                Delete
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" style="padding: 40px; text-align: center; color: #64748b;">
                                    No companies found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div style="margin-top: 25px;">
                {{ $companies->links() }}
            </div>

        </div>
    </div>
</x-app-layout>