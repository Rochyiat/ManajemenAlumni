<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAlumniRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $alumniId = $this->route('alumni')?->id;

        return [
            'full_name' => ['required', 'string', 'max:255'],
            'nis' => ['nullable', 'string', 'max:50', Rule::unique('alumnis', 'nis')->ignore($alumniId)],
            'nisn' => ['required', 'string', 'max:50', Rule::unique('alumnis', 'nisn')->ignore($alumniId)],
            'gender' => ['nullable', Rule::in(['male', 'female'])],
            'birth_place' => ['nullable', 'string', 'max:255'],
            'birth_date' => ['nullable', 'date', 'before:today'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($this->alumni?->user_id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:1000'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'graduation_year_id' => ['nullable', 'exists:graduation_years,id'],
            'class_id' => ['nullable', 'exists:classes,id'],
            'education_level' => ['nullable', 'string', 'max:100'],
            'current_university' => ['nullable', 'string', 'max:255'],
            'major' => ['nullable', 'string', 'max:255'],
            'employment_status' => ['nullable', Rule::in(['bekerja', 'kuliah', 'wirausaha', 'belum_bekerja'])],
            'company_name' => ['nullable', 'string', 'max:255'],
            'job_position' => ['nullable', 'string', 'max:255'],
            'salary' => ['nullable', 'numeric', 'min:0'],
            'linkedin' => ['nullable', 'url', 'max:255'],
            'instagram' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function getAlumni()
    {
        return $this->route('alumni');
    }
}
