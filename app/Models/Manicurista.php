<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Manicurista extends Model
{
    protected $table = 'manicuristas';

    protected $fillable = [
        'nombre',
        'celular',
        'correo',
        'activa'
    ];

    protected $casts = [
        'activa' => 'boolean',
    ];

    public function jornadas()    
    {
    return $this->hasMany(JornadaLaboral::class);
    }
    public function citas()
    {
        return $this->hasMany(Cita::class, 'manicurista_id');
    }
}