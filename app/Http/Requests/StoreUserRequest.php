<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// NOTE: look here
class StoreUserRequest extends FormRequest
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
            'username' => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
        ];
    }

    public function messages(): array
    {
        return [
            'username.required' => 'Foydalanuvchi nomi bo`lishi kerak.',
            'email.required'    => 'Email majburiy.',
            'email.email'       => 'Email ni to`g`ri kiriting.',
            'email.unique'      => 'Bunday email mavjud.',
        ];
    }
}
