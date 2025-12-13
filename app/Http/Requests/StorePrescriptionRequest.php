<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePrescriptionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Authorization handled by policy
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'diagnosis' => 'nullable|string|max:1000',
            'notes' => 'nullable|string|max:2000',
            'follow_up_instructions' => 'nullable|string|max:1000',
            'expires_at' => 'nullable|date|after:today',

            'items' => 'required|array|min:1',
            'items.*.drug_name' => 'required|string|max:255',
            'items.*.dosage' => 'required|string|max:255',
            'items.*.frequency' => 'required|string|max:255',
            'items.*.duration' => 'required|string|max:255',
            'items.*.notes' => 'nullable|string|max:500',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'items.required' => 'At least one medication must be added to the prescription.',
            'items.*.drug_name.required' => 'Drug name is required for all medications.',
            'items.*.dosage.required' => 'Dosage is required for all medications.',
            'items.*.frequency.required' => 'Frequency is required for all medications.',
            'items.*.duration.required' => 'Duration is required for all medications.',
        ];
    }
}
