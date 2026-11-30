<?php

namespace App\Http\Requests;

use App\Models\BreathingSession;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBreathingSessionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('own', $this->route('breathingSession')) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'feeling' => ['required', Rule::in(BreathingSession::FEELINGS)],
        ];
    }
}
