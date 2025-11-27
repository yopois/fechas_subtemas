<?php

namespace App\Http\Controllers;

use App\Models\FechasSubtemas;
use Illuminate\Http\Request;
use Laravel\Fortify\Features;
class FechasSubtemasController extends Controller
{
    /**
     * Mostrar listado de registros.
     */
    public function index(Request $request)
    {


       $query = FechasSubtemas::query();

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('materia', 'like', "%{$search}%")
                ->orWhere('grupo', 'like', "%{$search}%");
        }

        $fechasSubtemas = $query->orderBy('no_de_unidad')->paginate(13);

        return view('fechassubtemas.index', compact('fechasSubtemas'));
    }

    /**
     * Mostrar formulario de creación.
     */
    public function create()
    {
        return view('fechassubtemas.create');
    }

    /**
     * Guardar nuevo registro.
     */
    public function store(Request $request)
    {


$validated = $request->validate([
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

    FechasSubtemas::create($validated);

    return redirect()->route('fechassubtemas.index')->with('success', 'Registro guardado correctamente');


    }

    /**
     * Mostrar un registro específico.
     */
    public function show($id)
    {
         $fechasSubtema = FechasSubtemas::findOrFail($id);
        return view('fechassubtemas.show', compact('fechasSubtema'));
    }

    /**
     * Mostrar formulario de edición.
     */
    public function edit($id)
    {


        $fechasSubtema = FechasSubtemas::findOrFail($id);
        return view('fechassubtemas.edit', compact('fechasSubtema'));


        }

    /**
     * Update the specified resource in storage.
     * UPDATE - Actualizar unidad temática
     */

    public function update(Request $request, $id)
    {

$validatedData = $request->validate([
        'no_de_unidad' => 'required|string|max:2',
        'no_de_subtema' => 'required|string|max:15',
        'materia' => 'required|string|max:20',
        'grupo' => 'required|string|max:4',
        'periodo' => 'required|string|max:6',
        'rfc' => 'required|string|max:13',
        'fec_inicial_programada_periodo' => 'required|date',
        'fec_final_programada_periodo' => 'required|date',
        'fecha_inicio_real' => 'nullable|date',
        'fecha_final_real' => 'nullable|date',
        'fecha_inicial_real_programada_periodo' => 'nullable|date',
        'fecha_final_real_programada_periodo' => 'nullable|date',
    ]);
    [


    ];
        $fechasSubtemas = FechasSubtemas::findOrFail($id);


    try {
            // Actualizar la aseguradora
            $fechasSubtemas->update($validatedData);

            return redirect()
                ->route('fechassubtemas.index')
                ->with('success', 'Fechas actualizadas exitosamente');

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Error al actualizar las fechas: ' . $e->getMessage());
        }
    }




    /**
     * Eliminar un registro específico.
     */
    public function destroy($id)
    {
        try {
            $fechaSubtema = FechasSubtemas::findOrFail($id);
            $nombre = $fechaSubtema->nombre;

            $fechaSubtema->delete();

            return redirect()
                ->route('fechassubtemas.index')
                ->with('success', "La aseguradora '$nombre' fue eliminada exitosamente");

        } catch (\Exception $e) {
            return redirect()
                ->route('fechassubtemas.index')
                ->with('error', 'Error al eliminar la aseguradora: ' . $e->getMessage());
        }
    }
}
