<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Negocio;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class NegocioController extends Controller
{
    public function index()
    {
        return response()->json(Negocio::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'telefono_whatsapp' => 'nullable|string|max:20',
            'tiempo_espera_por_mesa' => 'nullable|integer|min:1',
        ]);

        $negocio = Negocio::create([
            ...$validated,
            'qr_token' => Str::random(20),
            'activo' => true,
        ]);

        return response()->json($negocio, 201);
    }

    public function show(Negocio $negocio)
    {
        return response()->json($negocio->load('zonas', 'usuarios'));
    }

    public function update(Request $request, Negocio $negocio)
    {
        $validated = $request->validate([
            'nombre' => 'sometimes|string|max:255',
            'telefono_whatsapp' => 'sometimes|nullable|string|max:20',
            'tiempo_espera_por_mesa' => 'sometimes|integer|min:1',
            'config_json' => 'sometimes|array',
            'activo' => 'sometimes|boolean',
        ]);

        $negocio->update($validated);
        return response()->json($negocio);
    }

    public function destroy(Negocio $negocio)
    {
        $negocio->delete();
        return response()->json(['message' => 'Negocio eliminado']);
    }
}