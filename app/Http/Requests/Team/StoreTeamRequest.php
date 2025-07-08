<?php

namespace App\Http\Requests\Team;

use Illuminate\Foundation\Http\FormRequest;

class StoreTeamRequest extends FormRequest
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
             'name' => 'required|string|max:255|unique:teams,name'
        ];
    }
        public function messages()
    {
        return [
            'name.required' => 'حقل اسم الفريق مطلوب.',
            'name.max' => 'اسم الفريق لا يجب أن يتجاوز 255 حرف.',
            'name.unique' => 'اسم الفريق موجود بالفعل، يرجى اختيار اسم آخر.',
        ];
    }
}
