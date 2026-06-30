<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GraduationYearRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $graduationYearId = $this->route('graduation_year')?->id;

        return [
            'year' => [
                'required',
                'numeric',
                'digits:4',
                'min:1900',
                'max:'.(date('Y') + 1),
                Rule::unique('graduation_years', 'year')->ignore($graduationYearId),
            ],
        ];
    }
}
