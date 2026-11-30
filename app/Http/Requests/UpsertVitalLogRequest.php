<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpsertVitalLogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'sleep_quality' => ['sometimes', 'nullable', 'integer', 'between:1,5'],
            'energy_level' => ['sometimes', 'nullable', 'integer', 'between:1,5'],
            'breathing_comfort' => ['sometimes', 'nullable', 'integer', 'between:1,5'],
            'systolic_bp' => ['sometimes', 'nullable', 'integer', 'between:60,260'],
            'diastolic_bp' => ['sometimes', 'nullable', 'integer', 'between:30,160'],
            'resting_heart_rate' => ['sometimes', 'nullable', 'integer', 'between:30,220'],
            'note' => ['sometimes', 'nullable', 'string', 'max:2000'],
        ];
    }
}
