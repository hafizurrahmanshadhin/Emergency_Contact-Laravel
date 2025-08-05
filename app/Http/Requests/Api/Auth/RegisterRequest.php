<?php

namespace App\Http\Requests\Api\Auth;

use App\Helpers\Helper;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class RegisterRequest extends FormRequest {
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
            'name'          => 'required|string|max:255',
            'phone_number'  => 'required|string|regex:/^\+?[0-9]{10,15}$/|unique:users,phone_number',
            'date_of_birth' => 'required|date|date_format:Y-m-d',
            'gender'        => 'required|string|in:male,female,others',
            'user_name'     => 'required|string|regex:/^[a-zA-Z0-9_]+$/|max:255|unique:users,user_name',
            'email'         => 'required|string|email|max:255|unique:users,email',
            'password'      => 'required|string|min:8|confirmed',
            'avatar'        => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:20480',
        ];
    }

    /**
     * Provide custom messages for validation errors.
     */
    public function messages(): array {
        return [
            'name.required'         => 'Geef een geldige naam op.',
            'phone_number.required' => 'Telefoonnummer is verplicht.',
            'phone_number.regex'    => 'Geef een geldig telefoonnummer op met landcode.',
            'phone_number.unique'   => 'Het telefoonnummer is al in gebruik.',
            'user_name.required'    => 'Een gebruikersnaam is vereist.',
            'user_name.regex'       => 'Gebruikersnamen mogen alleen letters, cijfers en onderstrepingstekens bevatten.',
            'user_name.unique'      => 'De gebruikersnaam is al in gebruik.',
            'email.required'        => 'Een geldig e-mailadres is verplicht.',
            'email.email'           => 'Voer een geldig e-mailadres in.',
            'email.unique'          => 'Het e-mailadres is al in gebruik.',
            'password.required'     => 'Wachtwoord is verplicht.',
            'password.min'          => 'Wachtwoord moet minstens 8 tekens bevatten.',
            'password.confirmed'    => 'Wachtwoorden komen niet overeen.',
            'avatar.required'       => 'Er is een avatarafbeelding vereist.',
            'avatar.image'          => 'Avatar moet een afbeeldingsbestand zijn.',
            'avatar.mimes'          => 'Avatar moet een bestand van het type jpeg, png, jpg, gif of svg zijn.',
        ];
    }

    /**
     * Handle a failed validation attempt.
     *
     * @param Validator $validator
     * @return void
     * @throws ValidationException
     */
    protected function failedValidation(Validator $validator): void {
        // Grab only the first validation error
        $firstError = $validator->errors()->first();
        $response   = $this->helper->jsonResponse(false, $firstError, 422, ['errors' => $validator->errors()], 422);
        throw new ValidationException($validator, $response);
    }
}
