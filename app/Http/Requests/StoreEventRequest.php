<?php

namespace App\Http\Requests;

use App\Models\Referee;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreEventRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('day_of_reference') && ! $this->has('reference')) {
            $this->merge([
                'reference' => $this->input('day_of_reference'),
            ]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'reference' => 'required|date',
            'events' => 'required|array|min:1',
            'events.*.day' => 'required|date',
            'events.*.hour' => ['required', 'regex:/^\d{2}:\d{2}(:\d{2})?$/'],
            'events.*.goals_home' => 'required|integer|min:0',
            'events.*.goals_away' => 'required|integer|min:0',
            'events.*.team_name_home' => 'required|string|exists:teams,name|different:events.*.team_name_away',
            'events.*.team_name_away' => 'required|string|exists:teams,name',
            'events.*.referee' => [
                'required',
                function ($attribute, $value, $fail) {
                    $shirtNumbers = is_array($value) ? $value : [$value];

                    if ($shirtNumbers === []) {
                        $fail("Has d'informar un àrbitre");

                        return;
                    }

                    foreach ($shirtNumbers as $shirtNumber) {
                        if (filter_var($shirtNumber, FILTER_VALIDATE_INT) === false) {
                            $fail("El dorsal de l'àrbitre ha de ser un número enter");

                            return;
                        }

                        if (! Referee::where('shirt_number', (int) $shirtNumber)->exists()) {
                            $fail("No existeix cap àrbitre amb el dorsal {$shirtNumber}");

                            return;
                        }
                    }
                },
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'reference.required' => "Has d'informar la data de referència",
            'reference.date' => 'La data de referència no és vàlida',
            'events.required' => "Has d'informar els partits de la jornada",
            'events.array' => 'El camp events ha de ser un llistat',
            'events.*.day.required' => "Has d'informar la data del partit",
            'events.*.hour.required' => "Has d'informar l'hora del partit",
            'events.*.goals_home.required' => "Has d'informar els gols de l'equip local",
            'events.*.goals_away.required' => "Has d'informar els gols de l'equip visitant",
            'events.*.team_name_home.required' => "Has d'informar l'equip local",
            'events.*.team_name_home.exists' => "L'equip local no existeix",
            'events.*.team_name_away.required' => "Has d'informar l'equip visitant",
            'events.*.team_name_away.exists' => "L'equip visitant no existeix",
            'events.*.referee.required' => "Has d'informar el dorsal de l'àrbitre",
        ];
    }
}
