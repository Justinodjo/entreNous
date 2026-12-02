<?php

namespace App\Http\Requests;

use App\Enums\ContactSubject;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email:rfc', 'max:255'],
            'subject' => ['required', Rule::in(array_map(fn ($s) => $s->value, ContactSubject::forContact()))],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ];
    }
}
