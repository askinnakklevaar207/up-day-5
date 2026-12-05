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
            'login'=>'required|string|min:6|regex:/^[A-Za-z0-9]+$/|unique: users,login',
            'fio'=>'required|string|regex:/^[А-Яа-яё-Ё]+$/',
            'email'=>'required|email|max:255|unique:users,email',
            'phone'=>'required|string|regex:/^\{+d}\({d3}\)\{d3}-\{d2}\-\{d2}$/',
            'password'=> 'required|string|min:8',
            'role'=>'user'
        ];
    }
}
