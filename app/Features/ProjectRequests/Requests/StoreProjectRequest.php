<?php

declare(strict_types=1);

namespace App\Features\ProjectRequests\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProjectRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'company' => ['nullable', 'string', 'max:255'],
            'project_type' => ['required', 'string', 'max:255'],
            'budget_range' => ['required', 'string', 'max:255'],
            'deadline' => ['nullable', 'date', 'after_or_equal:today'],
            'description' => ['required', 'string', 'min:20'],
            'file' => ['nullable', 'file', 'mimes:pdf,docx,zip,png,jpg', 'max:10240'], // 10MB limit
            'spam_detector' => ['nullable', 'string'],
        ];
    }
}
