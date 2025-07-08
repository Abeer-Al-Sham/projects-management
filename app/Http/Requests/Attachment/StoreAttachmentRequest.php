<?php

namespace App\Http\Requests\Attachment;

use App\Models\Comment;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAttachmentRequest extends FormRequest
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
        'attachment' => [
            'required',
            'file',
            'max:5120',
            'mimes:jpg,jpeg,png,pdf,doc,docx,xlsx,xls,txt,zip,rar'
        ],
        'attachable_type' => [
            'required',
            Rule::in([
                'App\Models\Project',
                'App\Models\Task',
                'App\Models\Comment',
            ]),
        ],
        'attachable_id' => ['required', 'integer'],
    ];
    }
}
