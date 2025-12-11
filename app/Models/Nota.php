<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nota extends Model
{
    use HasFactory;

    protected $fillable = [
        'estudiante_id',
        'actividad_id',
        'calificacion',
        'observaciones',
        'fecha_calificacion'
    ];

    protected $casts = [
        'fecha_calificacion' => 'datetime',
        'calificacion' => 'decimal:2'
    ];

    public function estudiante()
    {
        return $this->belongsTo(Estudiante::class);
    }

    public function actividad()
    {
        return $this->belongsTo(Actividad::class);
    }
}
