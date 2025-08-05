<?php

namespace App\Http\Requests\Api\Profile;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest {
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array {
        $userId = auth()->user()->id ?? null;

        return [
            'avatar'        => 'sometimes|image|mimes:jpeg,png,jpg,gif,svg|max:20480',
            'name'          => 'sometimes|required|string|max:255',
            'phone_number'  => 'sometimes|required|string|regex:/^\+?[0-9]{10,15}$/|unique:users,phone_number,' . $userId,
            'date_of_birth' => 'sometimes|required|date_format:Y-m-d',
            'gender'        => 'sometimes|required|in:male,female,others',
        ];
    }

    /**
     * Provide custom messages for validation errors.
     */
    public function messages(): array {
        return [
            'avatar.image'              => 'Het bestand moet een afbeelding zijn.',
            'avatar.mimes'              => 'Alleen jpeg, png, jpg, gif, svg zijn toegestaan.',
            'avatar.max'                => 'Bestand mag niet groter zijn dan 20MB.',
            'name.required'             => 'Naam is vereist.',
            'phone_number.required'     => 'Voer een geldig telefoonnummer in.',
            'phone_number.regex'        => 'Telefoonnummer moet de juiste indeling hebben, bijvoorbeeld +1234567890.',
            'phone_number.unique'       => 'Dit telefoonnummer is al in gebruik.',
            'date_of_birth.required'    => 'Voer een geldige geboortedatum in.',
            'date_of_birth.date_format' => 'Gebruik de indeling JJJJ-MM-DD.',
            'gender.required'           => 'Geslacht is vereist.',
            'gender.in'                 => 'Geslacht moet male, female of others zijn.',
        ];
    }
}
