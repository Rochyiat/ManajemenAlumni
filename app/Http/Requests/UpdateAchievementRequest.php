<?php

namespace App\Http\Requests;

use App\Enums\AchievementLevel;
use App\Enums\AchievementStatus;
use App\Enums\AchievementType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAchievementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'alumni_id' => ['required', 'exists:alumnis,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'achievement_type' => ['required', Rule::in(array_column(AchievementType::cases(), 'value'))],
            'achievement_level' => ['required', Rule::in(array_column(AchievementLevel::cases(), 'value'))],
            'organization' => ['nullable', 'string', 'max:255'],
            'achievement_date' => ['nullable', 'date', 'before_or_equal:today'],
            'year' => ['nullable', 'digits:4', 'integer', 'min:1900', 'max:' . (date('Y') + 1)],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'evidence_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
            'is_featured' => ['boolean'],
            'is_published' => ['boolean'],
            'status' => ['nullable', Rule::in(array_column(AchievementStatus::cases(), 'value'))],
        ];
    }

    public function messages(): array
    {
        return [
            'alumni_id.required' => 'Please select an alumni.',
            'alumni_id.exists' => 'Selected alumni does not exist.',
            'title.required' => 'Achievement title is required.',
            'title.max' => 'Achievement title must not exceed 255 characters.',
            'achievement_type.required' => 'Please select an achievement type.',
            'achievement_level.required' => 'Please select an achievement level.',
            'organization.max' => 'Organization name must not exceed 255 characters.',
            'achievement_date.before_or_equal' => 'Achievement date cannot be in the future.',
            'year.min' => 'Year must be at least 1900.',
            'year.max' => 'Year cannot be greater than ' . (date('Y') + 1) . '.',
            'photo.image' => 'Photo must be an image file.',
            'photo.mimes' => 'Photo must be JPG, JPEG, PNG, or WEBP.',
            'photo.max' => 'Photo must not exceed 2MB.',
            'evidence_file.file' => 'Evidence file must be a valid file.',
            'evidence_file.mimes' => 'Evidence file must be PDF, JPG, JPEG, PNG, or WEBP.',
            'evidence_file.max' => 'Evidence file must not exceed 5MB.',
        ];
    }
}
