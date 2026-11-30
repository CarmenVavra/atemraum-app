<?php

namespace App\Http\Requests;

use App\Enums\SmokeLogType;
use App\Enums\SmokeTrigger;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSmokeLogRequest extends FormRequest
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
            'type' => ['required', Rule::enum(SmokeLogType::class)],
            'trigger' => ['nullable', Rule::enum(SmokeTrigger::class)],
            'intensity' => ['nullable', 'integer', 'between:1,3'],
            'delay_minutes' => ['nullable', 'integer', 'between:0,240'],
        ];
    }
}
