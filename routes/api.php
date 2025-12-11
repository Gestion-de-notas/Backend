<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PersonaController;
use App\Http\Controllers\EstudianteController;
use App\Http\Controllers\ProfesorController;
use App\Http\Controllers\AsignaturaController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\PeriodoAcademicoController;
use App\Http\Controllers\OfertaAsignaturaController;
use App\Http\Controllers\EstudianteOfertaController;
use App\Http\Controllers\ActividadController;
use App\Http\Controllers\NotaController;

Route::post('/login', [AuthenticatedSessionController::class, 'store']);
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->middleware('auth:sanctum');

Route::middleware(['auth:sanctum', 'role'])->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user()->load('persona');
    });

    Route::apiResource('personas', PersonaController::class);
    Route::apiResource('estudiantes', EstudianteController::class);
    Route::apiResource('profesores', ProfesorController::class);
    Route::apiResource('asignaturas', AsignaturaController::class);

    Route::get('periodos-academicos/{periodoAcademico}/ofertas', [PeriodoAcademicoController::class, 'ofertas']);
    Route::apiResource('periodos-academicos', PeriodoAcademicoController::class);

    Route::get('oferta-asignaturas/form-data', [OfertaAsignaturaController::class, 'getFormData']);
    Route::get('oferta-asignaturas/seguimiento/ofertas', [OfertaAsignaturaController::class, 'ofertasParaSeguimiento']);
    Route::get('profesor/mis-asignaturas', [OfertaAsignaturaController::class, 'misAsignaturas']);
    Route::apiResource('oferta-asignaturas', OfertaAsignaturaController::class);

    // Gestión de estudiantes en ofertas
    Route::get('oferta-asignaturas/{oferta}/estudiantes', [EstudianteOfertaController::class, 'index']);
    Route::post('oferta-asignaturas/estudiantes', [EstudianteOfertaController::class, 'store']);
    Route::delete('oferta-asignaturas/{oferta}/estudiantes/{estudiante}', [EstudianteOfertaController::class, 'destroy']);
    
    // Procesamiento de Excel
    Route::post('estudiantes/procesar-excel', [EstudianteOfertaController::class, 'procesarExcel']);
    Route::post('oferta-asignaturas/estudiantes/masivo', [EstudianteOfertaController::class, 'crearMasivo']);
    
    // Gestión de actividades
    Route::get('actividades', [ActividadController::class, 'index']);
    Route::post('actividades', [ActividadController::class, 'store']);
    Route::get('actividades/{actividad}', [ActividadController::class, 'show']);
    Route::put('actividades/{actividad}', [ActividadController::class, 'update']);
    Route::patch('actividades/{actividad}', [ActividadController::class, 'update']);
    Route::delete('actividades/{actividad}', [ActividadController::class, 'destroy']);
    
    // Gestión de notas
    Route::get('notas/resumen', [NotaController::class, 'resumenPorOferta']);
    Route::apiResource('notas', NotaController::class);
});


