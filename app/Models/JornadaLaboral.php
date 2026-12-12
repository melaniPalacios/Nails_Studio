<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JornadaLaboral extends Model
{
    protected $table = 'jornadas_laborales';

    protected $fillable = [
        'manicurista_id',
        'dia_semana',
        'hora_inicio',
        'hora_fin'
    ];

    public function manicurista()
    {
        return $this->belongsTo(Manicurista::class);
    }
}