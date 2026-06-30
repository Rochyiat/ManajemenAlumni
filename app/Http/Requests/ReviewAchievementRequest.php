<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReviewAchievementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'review_notes' => ['required', 'string', 'min:10', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'review_notes.required' => 'Review notes are required.',
            'review_notes.min' => 'Review notes must be at least 10 characters.',
            'review_notes.max' => 'Review notes must not exceed 1000 characters.',
        ];
    }
}
