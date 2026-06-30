<?php

namespace App\Http\Requests;

use App\Enums\DocumentType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLegalizationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'document_type' => ['required', Rule::in(array_column(DocumentType::cases(), 'value'))],
            'document_number' => ['nullable', 'string', 'max:100'],
            'copies' => ['required', 'integer', 'min:1', 'max:20'],
            'purpose' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'uploaded_document' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ];
    }

    public function messages(): array
    {
        return [
            'document_type.required' => 'Please select a document type.',
            'document_type.in' => 'Invalid document type selected.',
            'copies.required' => 'Number of copies is required.',
            'copies.min' => 'At least 1 copy is required.',
            'copies.max' => 'Maximum 20 copies allowed.',
            'uploaded_document.required' => 'Please upload a scanned document.',
            'uploaded_document.file' => 'Invalid file type.',
            'uploaded_document.mimes' => 'File must be PDF, JPG, JPEG, or PNG.',
            'uploaded_document.max' => 'File size must not exceed 10MB.',
        ];
    }
}
