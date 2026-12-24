<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FilterTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'in:pending,in_progress,completed'],
            'priority' => ['nullable', 'in:low,medium,high'],
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
            'sort' => ['nullable', 'in:title,due_date,priority,status,created_at'],
            'direction' => ['nullable', 'in:asc,desc'],
        ];
    }
}