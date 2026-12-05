<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class BookingRequests extends FormRequest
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
            'room_id'=>'required|exists:rooms,id',
            'start_datetime'=> 'required|date|after_or_equal:now',
            'payment_method'=> 'required|in:credit,transfer,cash',
            'status'=>'required|in:new,set,end'
        ];
    }
}
