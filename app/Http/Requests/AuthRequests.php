<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class AuthRequests extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'login'=>'required|string|min:6|regex:/^[A-Za-z0-9]+$/|unique:users,login',
            'fio'=>'required|string|regex:/^[А-ЯЁа-яё\s\-]+$/u',
            'email'=>'required|email|max:255|unique:users,email',
            'phone'=>'required|string|regex:/^\+\d\(\d{3}\)\d{3}-\d{2}-\d{2}$/',
            'password'=> 'required|string|min:8',
            'role'=>'user'
        ];
    }
}
