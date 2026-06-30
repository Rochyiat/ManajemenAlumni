<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateJobRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $jobId = $this->route('job')?->id;

        return [
            'title' => ['required', 'string', 'max:255'],
            'company_name' => ['required', 'string', 'max:255'],
            'company_logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'industry' => ['nullable', 'string', 'max:255'],
            'employment_type' => ['required', Rule::in(['full_time', 'part_time', 'internship', 'contract', 'freelance'])],
            'work_mode' => ['required', Rule::in(['on_site', 'hybrid', 'remote'])],
            'location' => ['nullable', 'string', 'max:255'],
            'salary_min' => ['nullable', 'numeric', 'min:0'],
            'salary_max' => ['nullable', 'numeric', 'min:0', 'gte:salary_min'],
            'experience_level' => ['nullable', 'string', 'max:255'],
            'education_requirement' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:10000'],
            'requirements' => ['nullable', 'string', 'max:10000'],
            'benefits' => ['nullable', 'string', 'max:10000'],
            'application_url' => ['nullable', 'url', 'max:255'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:20'],
            'deadline' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Job title is required.',
            'company_name.required' => 'Company name is required.',
            'employment_type.required' => 'Employment type is required.',
            'work_mode.required' => 'Work mode is required.',
            'description.required' => 'Job description is required.',
            'salary_max.gte' => 'Maximum salary must be greater than or equal to minimum salary.',
            'company_logo.image' => 'Company logo must be an image.',
            'company_logo.mimes' => 'Company logo must be a JPG, JPEG, PNG, or WEBP file.',
            'company_logo.max' => 'Company logo must not exceed 2 MB.',
        ];
    }
}
