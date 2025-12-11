<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Directivo extends Model
{
    use HasFactory;

    protected $fillable = ['persona_id', 'cargo'];

    public function persona()
    {
        return $this->belongsTo(Persona::class);
    }
}
