<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTracerStudyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'status' => ['required', Rule::in(['bekerja', 'kuliah', 'wirausaha', 'belum_bekerja'])],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];

        $status = $this->input('status');

        if ($status === 'kuliah') {
            $rules = array_merge($rules, [
                'college_name' => ['required', 'string', 'max:255'],
                'college_major' => ['required', 'string', 'max:255'],
                'college_degree' => ['required', 'string', 'max:100'],
                'college_address' => ['nullable', 'string', 'max:1000'],
            ]);
        }

        if ($status === 'bekerja') {
            $rules = array_merge($rules, [
                'company_name' => ['required', 'string', 'max:255'],
                'job_position' => ['required', 'string', 'max:255'],
                'company_address' => ['nullable', 'string', 'max:1000'],
                'employment_sector' => ['nullable', 'string', 'max:255'],
                'salary_range' => ['required', 'numeric', 'min:0'],
                'employment_duration' => ['nullable', 'string', 'max:100'],
                'is_job_related_to_major' => ['required', 'boolean'],
            ]);
        }

        if ($status === 'wirausaha') {
            $rules = array_merge($rules, [
                'business_name' => ['required', 'string', 'max:255'],
                'business_type' => ['required', 'string', 'max:255'],
                'business_address' => ['nullable', 'string', 'max:1000'],
                'business_sector' => ['nullable', 'string', 'max:255'],
                'business_revenue' => ['nullable', 'numeric', 'min:0'],
                'business_employees' => ['nullable', 'integer', 'min:0'],
            ]);
        }

        if ($status === 'belum_bekerja') {
            $rules = array_merge($rules, [
                'unemployed_reason' => ['nullable', 'string', 'max:255'],
                'unemployed_details' => ['nullable', 'string', 'max:1000'],
                'is_looking_for_work' => ['nullable', 'boolean'],
            ]);
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Please select your current status.',
            'status.in' => 'Invalid status selected.',
            'college_name.required' => 'College name is required.',
            'college_major.required' => 'College major is required.',
            'college_degree.required' => 'College degree level is required.',
            'company_name.required' => 'Company name is required.',
            'job_position.required' => 'Job position is required.',
            'salary_range.required' => 'Salary range is required.',
            'is_job_related_to_major.required' => 'Please indicate if your job is related to your major.',
            'business_name.required' => 'Business name is required.',
            'business_type.required' => 'Business type is required.',
        ];
    }
}
