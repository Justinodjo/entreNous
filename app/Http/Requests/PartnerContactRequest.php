<?php

namespace App\Http\Requests;

use App\Enums\ContactSubject;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Formulaire « Parlons-en autour d'un café » de la page Partenaires. */
class PartnerContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'company' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'regex:/^\+?[0-9][0-9 .\-()]{6,18}$/'],
            'subject' => ['required', Rule::in(array_map(fn ($s) => $s->value, ContactSubject::forPartners()))],
            'message' => ['nullable', 'string', 'max:3000'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Le numéro de téléphone n\'est pas valide (ex. +229 97 00 00 00).',
        ];
    }
}
