<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GrupoLinea extends Model
{
    use HasFactory;

    /**
     * El nombre de la tabla asociada con el modelo.
     * (Equivalente a __tablename__ = "grupos_linea")
     */
    protected $table = 'grupos_linea';

    /**
     * Los atributos que se pueden asignar en masa.
     * (Los campos de tu Pydantic 'GrupoLineaCreate')
     */
    protected $fillable = [
        'clave',
        'descripcion',
        'tipo',
        'estatus',
    ];
}