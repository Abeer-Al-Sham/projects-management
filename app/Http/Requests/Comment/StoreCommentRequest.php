<?php

namespace App\Http\Requests\Comment;

use Illuminate\Foundation\Http\FormRequest;

class StoreCommentRequest extends FormRequest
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
            'content' => ['required', 'string', 'max:1000'],
            'commentable_id' => ['required', 'integer'],
            'commentable_type' => ['required', 'string'],
        ];
    }

    public function prepareForValidation(): void
    {
        if ($this->has('commentable_type')) {
            $type = match (strtolower($this->commentable_type)) {
                'project' => \App\Models\Project::class,
                'task' => \App\Models\Task::class,
                default => null,
            };

            $this->merge(['commentable_type' => $type ?? $this->commentable_type]);
        }
    }
}
