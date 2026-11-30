<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDoctorQuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('own', $this->route('doctorQuestion')) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'question' => ['sometimes', 'required', 'string', 'max:500'],
            'done' => ['sometimes', 'boolean'],
        ];
    }
}
