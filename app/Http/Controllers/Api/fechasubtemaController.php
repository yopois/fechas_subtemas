<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FechasSubtemas;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;

class fechasubtemaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $fechasSubtemas = FechasSubtemas::all();
        return response()->json($fechasSubtemas);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'no_de_unidad' => 'nullable|string|max:10',
            'no_de_subtema' => 'nullable|string|max:15',
            'materia' => 'nullable|string|max:20',
            'grupo' => 'nullable|string|max:4',
            'periodo' => 'nullable|string|max:6',
            'rfc' => 'nullable|string|max:13',
            'fec_inicial_programada_periodo' => 'nullable|date',
            'fec_final_programada_periodo' => 'nullable|date',
            'fecha_inicio_real' => 'nullable|date',
            'fecha_final_real' => 'nullable|date',
            'fecha_inicial_real_programada_periodo' => 'nullable|date',
            'fecha_final_real_programada_periodo' => 'nullable|date',
        ]);

        $fechasSubtemas = FechasSubtemas::create($request->all());
        return response()->json($fechasSubtemas, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $fechasSubtemas = FechasSubtemas::findOrFail($id);
            return response()->json($fechasSubtemas);
        } catch (ModelNotFoundException $e) {
            return response()->json(['error' => 'Aseguradora no encontrada'], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $request->validate([
            'no_de_unidad' => "required|string|unique:fechas_subtemas,no_de_unidad,{$id},no_de_unidad",
            'no_de_subtema' => 'nullable|string|max:15',
            'materia' => 'nullable|string|max:20',
            'grupo' => 'nullable|string|max:4',
            'periodo' => 'nullable|string|max:6',
            'rfc' => 'nullable|string|max:13',
            'fec_inicial_programada_periodo' => 'nullable|date',
            'fec_final_programada_periodo' => 'nullable|date',
            'fecha_inicio_real' => 'nullable|date',
            'fecha_final_real' => 'nullable|date',
            'fecha_inicial_real_programada_periodo' => 'nullable|date',
            'fecha_final_real_programada_periodo' => 'nullable|date',
        ]);

        $fechasSubtemas = FechasSubtemas::findOrFail($id);
        $fechasSubtemas->update($request->all());
        return response()->json($fechasSubtemas);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        FechasSubtemas::findOrFail($id)->delete();
        return response()->json(null, 204);
    }
}
