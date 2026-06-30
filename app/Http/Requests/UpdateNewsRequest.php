<?php

namespace App\Http\Requests;

use App\Enums\NewsCategory;
use App\Enums\NewsStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateNewsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $newsId = $this->route('news')?->id;

        return [
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', Rule::in(array_column(NewsCategory::cases(), 'value'))],
            'excerpt' => ['nullable', 'string', 'max:1000'],
            'content' => ['required', 'string', 'max:50000'],
            'featured_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', Rule::in(array_column(NewsStatus::cases(), 'value'))],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'News title is required.',
            'title.max' => 'News title must not exceed 255 characters.',
            'category.required' => 'Please select a category.',
            'content.required' => 'News content is required.',
            'content.max' => 'News content must not exceed 50,000 characters.',
            'featured_image.image' => 'Featured image must be an image file.',
            'featured_image.mimes' => 'Featured image must be JPG, JPEG, PNG, or WEBP.',
            'featured_image.max' => 'Featured image must not exceed 2MB.',
            'status.required' => 'Please select a status.',
        ];
    }
}
