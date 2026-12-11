<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreLogementRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'ville_id' => ['required', 'integer', 'exists:villes,id'],
            'titre' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'loyer' => ['required', 'numeric', 'min:0'],
            'surface' => ['required', 'integer', 'min:9'],
            'nombre_chambres' => ['required', 'integer', 'min:1', 'max:10'],
            'disponible_le' => ['required', 'date'],
            'meuble' => ['required', 'boolean'],
            'equipements' => ['nullable', 'array'],
            'equipements.*' => ['integer', 'distinct', 'exists:equipements,id'],
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'ville_id.required' => 'La ville est obligatoire.',
            'ville_id.integer' => 'La ville sélectionnée est invalide.',
            'ville_id.exists' => 'La ville sélectionnée n’existe pas.',
            'titre.required' => 'Le titre est obligatoire.',
            'titre.string' => 'Le titre doit être une chaîne de caractères.',
            'titre.max' => 'Le titre ne peut pas dépasser 255 caractères.',
            'description.required' => 'La description est obligatoire.',
            'description.string' => 'La description doit être une chaîne de caractères.',
            'loyer.required' => 'Le loyer est obligatoire.',
            'loyer.numeric' => 'Le loyer doit être un nombre.',
            'loyer.min' => 'Le loyer doit être positif.',
            'surface.required' => 'La surface est obligatoire.',
            'surface.integer' => 'La surface doit être un nombre entier.',
            'surface.min' => 'La surface doit être d’au moins 9 m².',
            'nombre_chambres.required' => 'Le nombre de chambres est obligatoire.',
            'nombre_chambres.integer' => 'Le nombre de chambres doit être un nombre entier.',
            'nombre_chambres.min' => 'Le nombre de chambres doit être au moins 1.',
            'nombre_chambres.max' => 'Le nombre de chambres ne peut pas dépasser 10.',
            'disponible_le.required' => 'La date de disponibilité est obligatoire.',
            'disponible_le.date' => 'La date de disponibilité doit être une date valide.',
            'meuble.required' => 'Le champ meublé est obligatoire.',
            'meuble.boolean' => 'Le champ meublé doit être vrai ou faux.',
            'equipements.array' => 'Les équipements doivent être fournis sous forme de liste.',
            'equipements.*.integer' => 'Chaque équipement doit être un identifiant valide.',
            'equipements.*.distinct' => 'Un équipement ne peut être sélectionné qu’une seule fois.',
            'equipements.*.exists' => 'Un équipement sélectionné n’existe pas.',
        ];
    }
}
