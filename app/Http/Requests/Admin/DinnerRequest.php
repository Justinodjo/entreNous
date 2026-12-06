<?php

namespace App\Http\Requests\Admin;

use App\Enums\DinnerStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DinnerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $dinner = $this->route('dinner');

        return [
            'sector_id' => ['required', 'integer', 'exists:sectors,id'],
            'partner_id' => ['nullable', 'integer', 'exists:partners,id'],
            'title' => ['required', 'string', 'max:150'],
            'title_accent' => ['required', 'string', 'max:60'],
            'slug' => ['nullable', 'string', 'max:160', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('dinners', 'slug')->ignore($dinner?->id)],
            'headline' => ['nullable', 'string', 'max:255'],
            'intro' => ['nullable', 'string', 'max:3000'],
            'chef_name' => ['nullable', 'string', 'max:120'],
            'starts_at' => ['required', 'date'],
            'capacity' => ['required', 'integer', 'min:1', 'max:200'],
            'price_fcfa' => ['required', 'integer', 'min:0', 'max:100000000'],
            'early_bird_price_fcfa' => ['nullable', 'integer', 'min:0', 'lt:price_fcfa', 'required_with:early_bird_until'],
            'early_bird_until' => ['nullable', 'date', 'required_with:early_bird_price_fcfa'],
            'status' => ['required', Rule::enum(DinnerStatus::class)],
            'audience' => ['nullable', 'string', 'max:2000'],
            'program' => ['nullable', 'string', 'max:2000'],
            'recap' => ['nullable', 'string', 'max:3000'],
            'attendees_count' => ['nullable', 'integer', 'min:0', 'max:500'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }
}