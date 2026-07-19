<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTripRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:5000'],
            'location_name' => ['required', 'string', 'max:200'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'cost_rub' => ['nullable', 'integer', 'min:0'],
            'rating_transport' => ['required', 'integer', 'between:1,5'],
            'rating_safety' => ['required', 'integer', 'between:1,5'],
            'rating_population' => ['required', 'integer', 'between:1,5'],
            'rating_vegetation' => ['required', 'integer', 'between:1,5'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'description' => (string) $this->input('description'),
            'cost_rub' => $this->input('cost_rub') === '' ? null : $this->input('cost_rub'),
        ]);
    }
}
