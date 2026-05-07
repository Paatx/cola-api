<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Zona;
use Illuminate\Http\Request;

class ZonaController extends Controller
{
    public function index()
    {
        return response()->json(Zona::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'negocio_id' => 'required|exists:negocios,id',
            'nombre' => 'required|string|max:100',
            'activa' => 'boolean',
        ]);

        $zona = Zona::create($validated);
        return response()->json($zona, 201);
    }

    public function show(Zona $zona)
    {
        return response()->json($zona);
    }

    public function update(Request $request, Zona $zona)
    {
        $validated = $request->validate([
            'nombre' => 'sometimes|string|max:100',
            'activa' => 'sometimes|boolean',
        ]);

        $zona->update($validated);
        return response()->json($zona);
    }

    public function destroy(Zona $zona)
    {
        $zona->delete();
        return response()->json(['message' => 'Zona eliminada']);
    }
}