<?php

namespace App\Http\Requests;

use App\Enums\FeedbackCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StorePlatformFeedbackRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
    public function authorize(): bool
    {
        return Auth::check();
    }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'category' => ['required', Rule::enum(FeedbackCategory::class)],
            'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }

    /**
     * Get custom messages for validation errors.
     */
    public function messages(): array
    {
        return [
            'category.required' => 'Please select a feedback category.',
            'message.required' => 'Please provide your feedback message.',
            'message.min' => 'Feedback message must be at least 10 characters.',
            'message.max' => 'Feedback message cannot exceed 2000 characters.',
            'rating.min' => 'Rating must be at least 1 star.',
            'rating.max' => 'Rating cannot exceed 5 stars.',
        ];
    }
}
