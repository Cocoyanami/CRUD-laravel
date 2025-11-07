<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGrupoLineaRequest extends FormRequest
{
    public function authorize()
    {
        // Cambia esto a 'true' para permitir que cualquiera use esta validación.
        // Puedes agregar lógica de permisos aquí más tarde.
        return true;
    }

    public function rules()
    {
        // Reglas de validación basadas en tu modelo
        return [
            'clave' => 'required|string|max:10',
            'descripcion' => 'required|string|max:255',
            'tipo' => 'required|string|max:50',
            'estatus' => 'required|string|max:20',
        ];
    }
}