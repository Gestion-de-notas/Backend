<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class OfertaAsignatura extends Model
{
    use HasFactory;

    protected $table = 'oferta_asignaturas';

    protected $fillable = [
        'asignatura_id',
        'profesor_id',
        'periodo_id',
        'cupos',
        'grupo',
    ];

    public function asignatura()
    {
        return $this->belongsTo(Asignatura::class);
    }

    public function profesor()
    {
        return $this->belongsTo(Profesor::class);
    }

    public function periodo()
    {
        return $this->belongsTo(PeriodoAcademico::class, 'periodo_id');
    }

    public function cortes()
    {
        return $this->hasMany(Corte::class, 'oferta_id');
    }

    public function actividades()
    {
        return $this->hasMany(Actividad::class);
    }

    public function estudiantes(): BelongsToMany
    {
        return $this->belongsToMany(Estudiante::class, 'estudiante_oferta', 'oferta_id', 'estudiante_id')
                    ->withPivot('fecha_inscripcion')
                    ->withTimestamps();
    }
}
