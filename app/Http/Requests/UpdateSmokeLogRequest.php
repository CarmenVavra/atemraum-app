<?php

namespace App\Http\Requests;

use App\Enums\SmokeTrigger;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSmokeLogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('own', $this->route('smokeLog')) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'trigger' => ['nullable', Rule::enum(SmokeTrigger::class)],
            'intensity' => ['nullable', 'integer', 'between:1,3'],
        ];
    }
}
