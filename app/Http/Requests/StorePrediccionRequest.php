<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePrediccionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Dado que se selecciona un participante desde un dropdown,
        // no se está ligando la predicción al usuario autenticado.
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'carrera_id' => ['required', 'exists:carreras,id'],
            'participante_id' => ['required', 'exists:participantes,id'],
            'p1_piloto_id' => ['required', 'exists:pilotos,id'],
            'p2_piloto_id' => ['required', 'exists:pilotos,id', 'different:p1_piloto_id'],
            'p3_piloto_id' => ['required', 'exists:pilotos,id', 'different:p1_piloto_id', 'different:p2_piloto_id'],
            'safety_car' => ['nullable', 'boolean'],
            'is_sprint' => ['nullable', 'boolean'],
            'safety_car_piloto_id' => ['nullable', 'exists:pilotos,id'],
            'abandono_piloto_id' => ['nullable', 'exists:pilotos,id'],
        ];
    }
}
