<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PeriodoAcademico extends Model
{
    use HasFactory;
    
    protected $table = 'periodos_academicos';

    protected $fillable = ['nombre', 'fecha_inicio', 'fecha_fin'];

    protected $casts = [
        'fecha_inicio' => 'date:Y-m-d',
        'fecha_fin' => 'date:Y-m-d',
    ];

    public function ofertas()
    {
        return $this->hasMany(OfertaAsignatura::class, 'periodo_id');
    }

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($periodoAcademico) {
            $periodoAcademico->ofertas()->delete();
        });
    }
}
