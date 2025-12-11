<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Estudiante extends Model
{
    protected $fillable = [
        'persona_id',
        'codigo_estudiantil',
        'estado'
    ];

    public function persona(): BelongsTo
    {
        return $this->belongsTo(Persona::class);
    }

    public function ofertas(): BelongsToMany
    {
        return $this->belongsToMany(OfertaAsignatura::class, 'estudiante_oferta', 'estudiante_id', 'oferta_id')
                    ->withPivot('fecha_inscripcion')
                    ->withTimestamps();
    }
}
