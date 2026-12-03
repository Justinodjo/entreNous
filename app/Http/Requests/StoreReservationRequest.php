<?php

namespace App\Http\Requests;

use App\Enums\PaymentMethod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => mb_strtolower(trim((string) $this->input('email'))),
        ]);
    }

    public function rules(): array
    {
        return [
            'dinner' => ['required', 'string', Rule::exists('dinners', 'slug')],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'job_title' => ['required', 'string', 'max:150'],
            'company' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'regex:/^\+?[0-9][0-9 .\-()]{6,18}$/'],
            'email' => ['required', 'email:rfc', 'max:255'],
            'challenge' => ['required', 'string', 'min:10', 'max:2000'],
            'dietary_notes' => ['nullable', 'string', 'max:255'],
            'payment_method' => ['required', Rule::enum(PaymentMethod::class)],
            'confidentiality' => ['accepted'],
            'contact_consent' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Le numéro de téléphone n\'est pas valide (ex. +229 97 00 00 00).',
            'confidentiality.accepted' => 'Vous devez vous engager à respecter la confidentialité des échanges.',
        ];
    }
}