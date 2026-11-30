<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRewardGoalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('own', $this->route('rewardGoal')) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'required', 'string', 'max:80'],
            'target_amount' => ['sometimes', 'numeric', 'between:1,100000'],
            'initial_amount' => ['sometimes', 'nullable', 'numeric', 'min:0'],
        ];
    }
}
