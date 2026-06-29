<?php

namespace App\Features\Settings\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateGeneralSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Add policy checks here later
    }

    public function rules(): array
    {
        return [
            'site_name' => ['required', 'string', 'max:255'],
            'site_description' => ['nullable', 'string'],
            'contact_email' => ['required', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:50'],
            'location' => ['nullable', 'string', 'max:255'],
            'primary_color' => ['required', 'string', 'max:50'],
            'secondary_color' => ['required', 'string', 'max:50'],
            'dark_mode_default' => ['required', 'boolean'],
        ];
    }
}
