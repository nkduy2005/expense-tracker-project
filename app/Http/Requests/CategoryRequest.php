<?php

namespace App\Http\Requests;

use App\Rules\CheckNameCategory;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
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
        if ($this->route("id")) {
            $checkNameCategory = new CheckNameCategory($this->user()->id, $this->route("id"));
        } else {
            $checkNameCategory = new CheckNameCategory($this->user()->id);
        }
        return [
            "name" => ["required", $checkNameCategory],
            "type" => ["required", Rule::in(["income", "expense"])]
        ];
    }
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([

            "status" => false,
            "message" => "validation errors",
            "errors" => $validator->errors()
        ], 422));
    }
}
