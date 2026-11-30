<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRewardGoalRequest extends FormRequest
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
            'title' => ['required', 'string', 'max:80'],
            'target_amount' => ['required', 'numeric', 'between:1,100000'],
            'initial_amount' => ['nullable', 'numeric', 'min:0', 'lte:target_amount'],
        ];
    }
}
