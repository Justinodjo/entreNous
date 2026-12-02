<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TestimonialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'author_name' => ['required', 'string', 'max:100'],
            'author_role' => ['required', 'string', 'max:150'],
            'sector_id' => ['nullable', 'integer', 'exists:sectors,id'],
            'quote' => ['required', 'string', 'min:20', 'max:600'],
        ];
    }
}
