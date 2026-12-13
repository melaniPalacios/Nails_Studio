<?php

namespace Database\Seeders;

use App\Models\Servicio;
use Illuminate\Database\Seeder;

class ServicioSeeder extends Seeder
{
    /**
     * Carga el catálogo inicial de servicios estándar del salón.
     */
    public function run(): void
    {
        $servicios = [
            [
                'nombre' => 'Manicure Tradicional',
                'descripcion' => 'Limpieza, limado, cuidado de cutícula y esmaltado tradicional.',
                'precio' => 25000,
                'duracion_minutos' => 30,
                'activo' => true,
            ],
            [
                'nombre' => 'Manicure Semipermanente',
                'descripcion' => 'Preparación completa de uña natural y esmaltado semipermanente de larga duración.',
                'precio' => 45000,
                'duracion_minutos' => 60,
                'activo' => true,
            ],
            [
                'nombre' => 'Pedicure Spa',
                'descripcion' => 'Exfoliación, hidratación profunda, cuidado de cutícula y esmaltado.',
                'precio' => 50000,
                'duracion_minutos' => 60,
                'activo' => true,
            ],
            [
                'nombre' => 'Uñas Acrílicas Esculpidas',
                'descripcion' => 'Extensión y moldeado en acrílico con acabado personalizado.',
                'precio' => 95000,
                'duracion_minutos' => 120,
                'activo' => true,
            ],
            [
                'nombre' => 'Retiro de Semipermanente',
                'descripcion' => 'Retiro seguro sin maltratar la uña natural e hidratación.',
                'precio' => 18000,
                'duracion_minutos' => 30,
                'activo' => true,
            ],
            [
                'nombre' => 'Diseño Nail Art',
                'descripcion' => 'Decoración artística personalizada por set de uñas.',
                'precio' => 35000,
                'duracion_minutos' => 45,
                'activo' => true,
            ],
        ];

        foreach ($servicios as $servicio) {
            Servicio::updateOrCreate(
                ['nombre' => $servicio['nombre']],
                $servicio
            );
        }
    }
}
