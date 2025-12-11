<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $table = 'cuentas';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'persona_id',
        'email_login',
        'password_hash',
        'debe_cambiar_password',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password_hash',
        'remember_token',
    ];

    protected $appends = ['is_directivo', 'is_profesor'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password_hash' => 'hashed',
            'debe_cambiar_password' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    public function persona()
    {
        return $this->belongsTo(Persona::class);
    }

    public function directivo()
    {
        return $this->hasOne(Directivo::class, 'persona_id', 'persona_id');
    }

    public function profesor()
    {
        return $this->hasOne(Profesor::class, 'persona_id', 'persona_id');
    }

    public function esDirectivo()
    {
        return $this->directivo()->exists();
    }

    public function esProfesor()
    {
        return $this->profesor()->exists();
    }

    public function getIsDirectivoAttribute()
    {
        return $this->esDirectivo();
    }

    public function getIsProfesorAttribute()
    {
        return $this->esProfesor();
    }
}
