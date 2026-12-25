<?php

namespace App\Http\Requests\Mentor;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreChallengeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'mentor';
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')->where('is_active', true)],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'points' => ['required', 'integer', 'min:10', 'max:10000'],
            'difficulty' => ['nullable', Rule::in(['easy', 'medium', 'hard'])],
            'external_url' => ['nullable', 'url:http,https', 'max:2048'],
            'flag' => ['required', 'string', 'max:255'],
            'status' => ['required', Rule::in(['draft', 'published', 'closed'])],
            'attachment' => ['nullable', 'file', 'max:20480'],
            'material_ids' => ['nullable', 'array'],
            'material_ids.*' => ['integer', 'exists:materials,id'],
        ];
    }
}
