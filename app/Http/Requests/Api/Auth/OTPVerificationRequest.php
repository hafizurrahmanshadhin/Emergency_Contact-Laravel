<?php

namespace App\Http\Requests\Api\Auth;

use App\Helpers\Helper;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class OTPVerificationRequest extends FormRequest {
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
            'otp' => 'required|string|max:4|min:4',
        ];
    }

    /**
     * Provide custom messages for validation errors.
     */
    public function messages(): array {
        return [
            'otp.required' => 'Een geldige OTP-code is vereist.',
            'otp.string'   => 'OTP-code moet tekst zijn.',
            'otp.min'      => 'OTP-code moet minstens 4 karakters lang zijn.',
            'otp.max'      => 'OTP-code mag niet meer dan 4 karakters hebben.',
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
