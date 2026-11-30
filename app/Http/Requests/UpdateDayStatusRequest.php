<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDayStatusRequest extends FormRequest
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
            'hard_day' => ['sometimes', 'boolean'],
            'smoke_free_day' => ['sometimes', 'boolean'],
        ];
    }
}
