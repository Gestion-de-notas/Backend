<?php

namespace App\Http\Controllers;

use App\Models\PeriodoAcademico;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeriodoAcademicoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return PeriodoAcademico::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
        ]);

        $periodo = PeriodoAcademico::create($request->all());

        return response()->json($periodo, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(PeriodoAcademico $periodoAcademico)
    {
        return $periodoAcademico;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PeriodoAcademico $periodoAcademico)
    {
        $validatedData = $request->validate([
            'nombre' => 'sometimes|filled|string|max:255',
            'fecha_inicio' => 'sometimes|filled|date',
            'fecha_fin' => 'sometimes|filled|date|after_or_equal:fecha_inicio',
        ]);

        // Actualizar directamente con SQL para asegurar que funcione
        \DB::table('periodos_academicos')
            ->where('id', $periodoAcademico->id)
            ->update($validatedData);

        // Obtener el registro actualizado
        $updated = PeriodoAcademico::find($periodoAcademico->id);

        return response()->json($updated);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PeriodoAcademico $periodoAcademico)
    {
        $periodoAcademico->delete();

        return response()->json(null, 204);
    }

    public function ofertas(PeriodoAcademico $periodoAcademico)
    {
        $ofertas = $periodoAcademico->ofertas()->with(['asignatura', 'profesor.persona', 'cortes'])->get();
        return response()->json($ofertas);
    }
}
