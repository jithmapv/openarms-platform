<?php

namespace App\Http\Requests;

use App\Enums\UserRole;
use App\Models\ServiceProgram;
use Illuminate\Foundation\Http\FormRequest;

class StoreServiceProgramRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() && $this->user()->hasRole(UserRole::RESOURCE_PERSON);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $minRate = ServiceProgram::getMinimumHourlyRate();

        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:1000'],
            'price' => [
                'required',
                'numeric',
                'min:' . $minRate,
            ],
            'currency' => ['required', 'string', 'in:LKR'],
            'is_active' => ['boolean'],
            // Note: duration_minutes and delivery_mode are automatically set by the model
        ];
    }

    /**
     * Get custom error messages
     */
    public function messages(): array
    {
        $minRate = ServiceProgram::getMinimumHourlyRate();

        return [
            'price.min' => "The minimum hourly rate is {$minRate} LKR. Please enter a value equal to or greater than this amount.",
        ];
    }

    /**
     * Get custom attribute names
     */
    public function attributes(): array
    {
        return [
            'price' => 'hourly rate',
        ];
    }
}
