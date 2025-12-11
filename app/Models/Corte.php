<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Corte extends Model
{
    use HasFactory;

    protected $table = 'cortes';

    protected $fillable = [
        'oferta_id',
        'nombre',
        'peso',
        'orden',
        'descripcion',
    ];

    public function oferta()
    {
        return $this->belongsTo(OfertaAsignatura::class, 'oferta_id');
    }
}
