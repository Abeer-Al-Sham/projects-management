<?php

namespace App\Http\Requests\Task;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
         'project_id' => ['required', 'exists:projects,id'],
        'name' => ['required', 'string', 'max:255','unique:tasks,name'],
        'description' => ['nullable', 'string'],
        'status' => ['nullable', 'in:pending,in_progress,completed'],
        'priority' => ['nullable', 'in:low,medium,high'],
        'due_date' => ['nullable', 'date','date_format:Y-m-d'],
        'assigned_to_user_id' => ['nullable', 'exists:users,id'],
        ];
    }
}
