<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\GrupoLineaController;

// Esto crea automáticamente:
// GET    /api/grupos        (index)
// POST   /api/grupos        (store)
// GET    /api/grupos/{id}   (show)
// PUT/PATCH /api/grupos/{id} (update)
// DELETE /api/grupos/{id}   (destroy)
Route::apiResource('grupos', GrupoLineaController::class);