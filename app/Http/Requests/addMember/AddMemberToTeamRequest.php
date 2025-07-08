<?php

namespace App\Http\Requests\addMember;

use Illuminate\Foundation\Http\FormRequest;

class AddMemberToTeamRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('add Member to team', $this->route('team'));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|exists:teams,name',
            'user_id' => 'required|integer|exists:users,id',
        ];
    }
}
