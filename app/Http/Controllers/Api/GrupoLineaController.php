<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\GrupoLinea;
use App\Http\Requests\StoreGrupoLineaRequest; // Importamos nuestra validación
use Illuminate\Http\Request;

class GrupoLineaController extends Controller
{
    public function index()
    {
        return GrupoLinea::all();
    }

    public function store(StoreGrupoLineaRequest $request)
    {
        $grupo = GrupoLinea::create($request->validated());
        return response()->json($grupo, 201); 
    }

 
    public function show(GrupoLinea $grupo)
    {
       
        return $grupo;
    }

    public function update(StoreGrupoLineaRequest $request, GrupoLinea $grupo)
    {
        $grupo->update($request->validated());
        return response()->json($grupo, 200); 
    }

    public function destroy(GrupoLinea $grupo)
    {
        $grupo->delete();
        return response()->json(null, 204); 
    }
}