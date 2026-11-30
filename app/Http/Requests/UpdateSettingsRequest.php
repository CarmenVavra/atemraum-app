<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSettingsRequest extends FormRequest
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
            'baseline_daily_cigarettes' => ['sometimes', 'integer', 'between:1,80'],
            'pack_price' => ['sometimes', 'numeric', 'between:0.5,50'],
            'cigarettes_per_pack' => ['sometimes', 'integer', 'between:5,50'],
            'daily_limit' => ['sometimes', 'integer', 'between:1,80'],
            'wake_time' => ['sometimes', 'date_format:H:i'],
            'theme' => ['sometimes', Rule::in(['dark', 'light'])],
            'show_blood_pressure' => ['sometimes', 'boolean'],
        ];
    }
}
