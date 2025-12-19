<?php

namespace App\Http\Requests;

use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreBookingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'service_program_id' => ['required', 'exists:service_programs,id'],
            'resource_person_id' => ['required', 'exists:users,id'],
            'scheduled_at' => ['required', 'date', 'after:now'],
            'patient_notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function ($validator) {
            if ($this->has('scheduled_at') && $this->has('resource_person_id')) {
                $scheduledAt = Carbon::parse($this->scheduled_at);
                $resourcePersonId = $this->resource_person_id;

                // Check for booking conflicts
                if (Booking::hasConflict($resourcePersonId, $scheduledAt)) {
                    $validator->errors()->add(
                        'scheduled_at',
                        'This time slot is already booked. Please choose another time.'
                    );
                }
            }
        });
    }

    /**
     * Get custom error messages
     */
    public function messages(): array
    {
        return [
            'scheduled_at.after' => 'You can only book sessions in the future.',
        ];
    }
}
