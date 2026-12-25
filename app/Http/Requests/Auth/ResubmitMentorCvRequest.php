<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class ResubmitMentorCvRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'mentor'
            && $this->user()->mentorProfile?->status === 'rejected';
    }

    public function rules(): array
    {
        return [
            'revisi_cv' => ['required', 'file', 'mimes:pdf', 'extensions:pdf', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'revisi_cv.required' => 'Unggah CV revisi dalam format PDF.',
            'revisi_cv.mimes' => 'CV revisi harus berupa file PDF.',
            'revisi_cv.extensions' => 'Nama file CV revisi harus berakhiran .pdf.',
            'revisi_cv.max' => 'Ukuran CV revisi maksimal 5 MB.',
        ];
    }
}
