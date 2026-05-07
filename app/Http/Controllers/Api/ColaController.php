<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cola;
use Illuminate\Http\Request;

class ColaController extends Controller
{
    /**
     * Lista todas las entradas activas de la cola del negocio.
     */
    public function index()
    {
        $cola = Cola::with('zona')
            ->whereIn('estado', ['esperando', 'avisado'])
            ->orderBy('posicion')
            ->get();

        return response()->json($cola);
    }

    /**
     * Añade una nueva entrada a la cola (walk-in manual).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'negocio_id' => 'required|exists:negocios,id',
            'zona_id' => 'nullable|exists:zonas,id',
            'nombre' => 'required|string|max:100',
            'telefono' => 'required|string|max:20',
            'num_personas' => 'required|integer|min:1',
        ]);

        // Calcular siguiente posición
        $ultimaPosicion = Cola::where('negocio_id', $validated['negocio_id'])
            ->whereIn('estado', ['esperando', 'avisado'])
            ->max('posicion') ?? 0;

        $entrada = Cola::create([
            ...$validated,
            'estado' => 'esperando',
            'posicion' => $ultimaPosicion + 1,
        ]);

        return response()->json($entrada, 201);
    }

    /**
     * Muestra una entrada concreta.
     */
    public function show(Cola $cola)
    {
        return response()->json($cola->load('zona', 'negocio'));
    }

    /**
     * Actualiza el estado de una entrada (avisar, sentar, cancelar).
     */
    public function update(Request $request, Cola $cola)
    {
        $validated = $request->validate([
            'estado' => 'sometimes|in:esperando,avisado,sentado,cancelado,no_show',
        ]);

        // Si se marca como avisado, guardar timestamp
        if (($validated['estado'] ?? null) === 'avisado') {
            $cola->avisado_en = now();
        }

        // Si sale de la cola, guardar timestamp de finalización
        if (in_array($validated['estado'] ?? null, ['sentado', 'cancelado', 'no_show'])) {
            $cola->finalizado_en = now();
        }

        $cola->update($validated);

        return response()->json($cola);
    }

    /**
     * Elimina una entrada de la cola.
     */
    public function destroy(Cola $cola)
    {
        $cola->delete();
        return response()->json(['message' => 'Eliminado correctamente']);
    }
}