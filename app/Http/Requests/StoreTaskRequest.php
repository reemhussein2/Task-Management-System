<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', \App\Models\Task::class);
    }

    public function rules(): array
    {
        $user = $this->user();

        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',

            'department_id' => [
                'required',
                Rule::exists('departments', 'id'),
                ...($user->isManager()
                    ? [Rule::in([$user->department_id])]
                    : []),
            ],

            'assigned_to' => [
                'nullable',
                Rule::exists('users', 'id')->where(function ($query) {
                    $query->where('role', 'employee')
                        ->where('is_active', true)
                        ->where('department_id', $this->input('department_id'));
                }),
            ],

            'priority' => 'required|in:low,medium,high',
            'status' => 'required|in:pending,in_progress,completed',
            'due_date' => 'nullable|date',
        ];
    }
}