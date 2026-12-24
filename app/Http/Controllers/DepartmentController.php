<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Company;
use App\Http\Requests\StoreDepartmentRequest;
use App\Http\Requests\UpdateDepartmentRequest;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::with('company')
            ->withCount(['users', 'tasks'])
            ->when(request('company_id'), function ($query) {
                $query->where('company_id', request('company_id'));
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $companies = Company::orderBy('name')->get();

        return view('admin.departments.index', compact('departments', 'companies'));
    }

    public function create()
    {
        $companies = Company::orderBy('name')->get();

        return view('admin.departments.create', compact('companies'));
    }

    public function store(StoreDepartmentRequest $request)
    {
        Department::create($request->validated());

        return redirect()
            ->route('admin.departments.index')
            ->with('success', 'Department created successfully.');
    }

    public function show(Department $department)
    {
        $department->load('company')
            ->loadCount(['users', 'tasks']);

        return view('admin.departments.show', compact('department'));
    }

    public function edit(Department $department)
    {
        $companies = Company::orderBy('name')->get();

        return view('admin.departments.edit', compact('department', 'companies'));
    }

    public function update(UpdateDepartmentRequest $request, Department $department)
    {
        $department->update($request->validated());

        return redirect()
            ->route('admin.departments.index')
            ->with('success', 'Department updated successfully.');
    }

    public function destroy(Department $department)
    {
        if ($department->tasks()->exists()) {
            return redirect()
                ->route('admin.departments.index')
                ->with('error', 'Cannot delete this department because it has tasks.');
        }

        $department->delete();

        return redirect()
            ->route('admin.departments.index')
            ->with('success', 'Department deleted successfully.');
    }
}