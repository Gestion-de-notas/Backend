<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profesor extends Model
{
    use HasFactory;

    protected $table = 'profesores';

    protected $fillable = ['persona_id', 'categoria'];

    public function persona()
    {
        return $this->belongsTo(Persona::class);
    }

    public function ofertas()
    {
        return $this->hasMany(OfertaAsignatura::class);
    }
}
