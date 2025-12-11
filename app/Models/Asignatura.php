<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asignatura extends Model
{
    protected $fillable = [
        'codigo',
        'nombre',
        'cantidad_creditos',
        'departamento',
    ];

    public function ofertas()
    {
        return $this->hasMany(OfertaAsignatura::class);
    }
}
