<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rules\Password;

class SignupRequest extends FormRequest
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
            "email" => "required|email",
            // mat khau co it nhat 6 ky tu: trong do co it nhat mot ky tu thuong, 1 ky tu in hoa, mot so, mot ky tu dac biet
            "password" => ["required", "confirmed", Password::min(6)->mixedCase()->numbers()->symbols()->uncompromised()],
            "password_confirmation" => "required",
            "name" => "required|string"
        ];
    }
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            "status" => false,
            "message" => "Validation errors",
            "errors" => $validator->errors()
        ], 422));
    }
}
