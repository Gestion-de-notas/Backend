<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Actividad extends Model
{
    use HasFactory;

    protected $table = 'actividades';

    protected $fillable = [
        'oferta_asignatura_id',
        'corte_id',
        'nombre',
        'descripcion',
        'fecha_entrega',
        'peso'
    ];

    protected $casts = [
        'fecha_entrega' => 'date',
        'peso' => 'decimal:2'
    ];

    protected static function boot()
    {
        parent::boot();

        // Eliminar notas asociadas cuando se elimine la actividad
        static::deleting(function ($actividad) {
            $actividad->notas()->delete();
        });
    }

    public function ofertaAsignatura()
    {
        return $this->belongsTo(OfertaAsignatura::class);
    }

    public function corte()
    {
        return $this->belongsTo(Corte::class);
    }

    public function notas()
    {
        return $this->hasMany(Nota::class);
    }
}
