<?php

namespace App\Features\Sections\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'array'],
            'title.en' => ['required', 'string', 'max:255'],
            'title.ar' => ['required', 'string', 'max:255'],
            'content' => ['nullable', 'array'],
            'content.en' => ['nullable', 'string'],
            'content.ar' => ['nullable', 'string'],
            'status' => ['required', 'in:active,inactive,draft'],
            'sort_order' => ['required', 'integer'],
            'image' => ['nullable', 'image', 'max:30720'],
            'settings' => ['nullable', 'array'],
            'settings.image_alt' => ['nullable', 'string', 'max:255'],
            'settings.image_caption' => ['nullable', 'string', 'max:255'],
        ];
    }

    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        \Illuminate\Support\Facades\Log::error('Section Validation Failed:', [
            'errors' => $validator->errors()->toArray(),
            'files' => $_FILES,
            'input' => $this->all(),
        ]);

        parent::failedValidation($validator);
    }
}
