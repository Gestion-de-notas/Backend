<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Persona extends Model
{
    use HasFactory;

    protected $fillable = [
        'documento',
        'nombre',
        'apellido',
        'email',
        'telefono',
    ];

    protected $appends = ['is_directivo', 'is_profesor'];

    public function cuenta()
    {
        return $this->hasOne(User::class);
    }

    public function profesor()
    {
        return $this->hasOne(Profesor::class);
    }

    public function directivo()
    {
        return $this->hasOne(Directivo::class);
    }

    public function getIsDirectivoAttribute()
    {
        return $this->directivo()->exists();
    }

    public function getIsProfesorAttribute()
    {
        return $this->profesor()->exists();
    }
}
