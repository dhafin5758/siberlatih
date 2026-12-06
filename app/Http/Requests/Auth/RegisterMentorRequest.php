<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RegisterMentorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $email = $this->input('email');

        $this->merge([
            'email' => is_string($email) ? Str::lower(trim($email)) : $email,
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'mentor_type' => ['required', Rule::in(['alumni', 'guru', 'expert'])],
            'cv_file' => ['required', 'file', 'mimes:pdf', 'extensions:pdf', 'max:5120'],
            'password' => ['required', 'string', 'min:8'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'Email tersebut sudah terdaftar.',
            'mentor_type.in' => 'Pilih jenis mentor yang tersedia.',
            'cv_file.required' => 'Unggah CV dalam format PDF.',
            'cv_file.mimes' => 'CV harus berupa file PDF.',
            'cv_file.extensions' => 'Nama file CV harus berakhiran .pdf.',
            'cv_file.max' => 'Ukuran CV maksimal 5 MB.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ];
    }
}
