<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StartReductionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Ohne Datum startet die Reduktion sofort, mit Datum an diesem Tag (heute bis in 60 Tagen).
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:today', 'before_or_equal:'.now()->addDays(60)->toDateString()],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'date.after_or_equal' => 'Bitte wähle heute oder einen Tag in der Zukunft.',
            'date.before_or_equal' => 'Bitte wähle einen Tag innerhalb der nächsten 60 Tage.',
        ];
    }
}
