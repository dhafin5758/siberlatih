<?php

namespace App\Http\Requests\Pembina;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReviewMentorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'pembina';
    }

    public function rules(): array
    {
        return [
            'decision' => ['required', Rule::in(['approve', 'reject', 'deactivate'])],
            'reason' => ['exclude_unless:decision,reject', 'required', 'string', 'max:2000'],
            'version' => ['exclude_if:decision,deactivate', 'required', 'string', 'size:64'],
        ];
    }

    public function messages(): array
    {
        return [
            'reason.required' => 'Alasan penolakan wajib diisi.',
            'reason.max' => 'Alasan penolakan maksimal 2.000 karakter.',
            'version.required' => 'Muat ulang halaman sebelum meninjau pengajuan.',
        ];
    }
}
