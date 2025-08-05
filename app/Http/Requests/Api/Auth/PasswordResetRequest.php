<?php

namespace App\Http\Requests\Api\Auth;

use App\Helpers\Helper;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class PasswordResetRequest extends FormRequest {
    private Helper $helper;

    public function __construct(Helper $helper) {
        $this->helper = $helper;
        parent::__construct();
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array {
        return [
            'password' => 'required|string|min:8|confirmed',
        ];
    }

    /**
     * Provide custom messages for validation errors.
     */
    public function messages(): array {
        return [
            'password.required'  => 'Vul a.u.b. een wachtwoord in.',
            'password.min'       => 'Het wachtwoord moet minstens 8 tekens bevatten.',
            'password.confirmed' => 'De wachtwoorden komen niet overeen.',
        ];
    }

    /**
     * Handle a failed validation attempt.
     *
     * @param Validator $validator
     * @return void
     *
     * @throws HttpResponseException
     */
    protected function failedValidation(Validator $validator): void {
        throw new HttpResponseException(
            // $this->helper->jsonResponse(false, 'Validation Failed', 422, ['errors' => $validator->errors()], 422)
            $this->helper->jsonResponse(false, 'Validatie mislukt', 422, ['errors' => $validator->errors()], 422)
        );
    }
}
