<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'season_label' => ['nullable', 'string', 'max:100'],
            'cancellation_days' => ['required', 'integer', 'min:0', 'max:60'],
            'service_fee_fcfa' => ['required', 'integer', 'min:0', 'max:10000000'],
            'contact_phone' => ['nullable', 'string', 'max:50'],
            'contact_email' => ['nullable', 'email:rfc', 'max:255'],
            'contact_address' => ['nullable', 'string', 'max:255'],
            'contact_location' => ['nullable', 'string', 'max:150'],
            'social_linkedin' => ['nullable', 'url', 'max:255'],
            'social_instagram' => ['nullable', 'url', 'max:255'],
            'social_facebook' => ['nullable', 'url', 'max:255'],
            'testimonials_enabled' => ['nullable', 'in:0,1'],
            'social_whatsapp' => ['nullable', 'url', 'max:255'],
        ];
    }
}