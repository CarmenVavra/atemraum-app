<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBreathingSessionRequest extends FormRequest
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
            'planned_seconds' => ['required', 'integer', Rule::in([60, 120, 180])],
            'duration_seconds' => ['required', 'integer', 'between:0,600'],
            'completed' => ['required', 'boolean'],
        ];
    }
}
