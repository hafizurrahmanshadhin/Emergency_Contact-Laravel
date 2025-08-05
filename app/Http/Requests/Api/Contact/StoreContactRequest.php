<?php

namespace App\Http\Requests\Api\Contact;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreContactRequest extends FormRequest {
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array {
        $userId = auth()->id();
        return [
            'name'         => 'required|string|max:255',
            'phone_number' => [
                'required',
                'string',
                'max:20',
                Rule::unique('contacts', 'phone_number')
                    ->where(fn($query) => $query->where('user_id', auth()->id())),
            ],
            'avatar'       => 'nullable|image|mimes:jpg,jpeg,png,gif|max:20480',
        ];
    }

    /**
     * Provide custom messages for validation errors.
     */
    public function messages(): array {
        return [
            'name.required'         => 'Voer een geldige naam in.',
            'phone_number.required' => 'Voer een geldig telefoonnummer in.',
            'phone_number.unique'   => 'Je hebt al een contact met dit telefoonnummer.',
            'phone_number.max'      => 'Telefoonnummer mag niet langer zijn dan 20 tekens.',
            'avatar.image'          => 'Het bestand moet een afbeelding zijn.',
            'avatar.mimes'          => 'Het bestand moet van het type jpg, jpeg, png of gif zijn.',
            'avatar.max'            => 'De afbeeldingsgrootte mag niet groter zijn dan 20MB.',
        ];
    }
}
