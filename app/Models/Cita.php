<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cita extends Model
{
    protected $table = 'citas';

    protected $fillable = [
        'codigo_reserva',
        'servicio_id',
        'manicurista_id',
        'fecha',
        'hora_inicio',
        'hora_fin',
        'precio',
        'duracion_minutos',
        'cliente_nombre',
        'cliente_celular',
        'cliente_correo',
        'estado',
    ];

    protected $casts = [
        'fecha' => 'date:Y-m-d',
        'precio' => 'decimal:2',
        'duracion_minutos' => 'integer',
    ];

    public function servicio(): BelongsTo
    {
        return $this->belongsTo(Servicio::class, 'servicio_id');
    }

    public function manicurista(): BelongsTo
    {
        return $this->belongsTo(Manicurista::class, 'manicurista_id');
    }
}