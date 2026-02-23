<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class ApiRequest extends FormRequest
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
        ];
    }

    /**
     * Handle a failed validation attempt.
     */
    protected function failedValidation(Validator $validator): void
    {
        $messageBag = $validator->errors();
        $fields = $messageBag->keys();
        $field = $fields[0] ?? 'error';
        $message = $messageBag->first($field);

        throw new HttpResponseException(response()->json([
            'success' => false,
            'data' => [],
            'message' => [$message],
            'error' => [
                $field => $message,
            ],
        ], 422));
    }
}
