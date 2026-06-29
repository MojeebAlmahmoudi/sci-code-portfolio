<?php

namespace App\Features\Projects\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:projects,slug,' . $this->route('project')->id],
            'description' => ['nullable', 'string'],
            'client' => ['nullable', 'string', 'max:255'],
            'url' => ['nullable', 'url', 'max:255'],
            'github_url' => ['nullable', 'url', 'max:255'],
            'technologies' => ['nullable', 'array'],
            'status' => ['required', 'in:published,draft'],
            'is_featured' => ['required', 'boolean'],
            'sort_order' => ['required', 'integer'],
            'completed_at' => ['nullable', 'date'],
        ];
    }
}
