<?php

namespace Database\Seeders;

use App\Models\Tarea;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TareasTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tareas = [
            [
                'titulo' => 'Reunión de equipo semanal',
                'descripcion' => 'Revisar el progreso de los proyectos en curso y planificar la semana.',
                'estado' => 'pendiente',
                'categoria' => 'Trabajo',
                'fecha_vencimiento' => now()->addDays(2),
                'prioridad' => 'alta',
            ],
            [
                'titulo' => 'Preparar presentación del cliente',
                'descripcion' => 'Crear slides y documentación para la reunión con el cliente XYZ.',
                'estado' => 'en progreso',
                'categoria' => 'Trabajo',
                'fecha_vencimiento' => now()->addDays(5),
                'prioridad' => 'alta',
            ],
            [
                'titulo' => 'Hacer ejercicio',
                'descripcion' => 'Rutina de ejercicio de 30 minutos en el gimnasio.',
                'estado' => 'completada',
                'categoria' => 'Salud',
                'fecha_vencimiento' => now()->subDays(1),
                'prioridad' => 'media',
            ],
            [
                'titulo' => 'Leer libro de Laravel',
                'descripcion' => 'Avanzar dos capítulos del libro sobre desarrollo con Laravel.',
                'estado' => 'pendiente',
                'categoria' => 'Estudio',
                'fecha_vencimiento' => now()->addDays(7),
                'prioridad' => 'baja',
            ],
        ];

        foreach ($tareas as $tarea) {
            Tarea::create($tarea);
        }
    }
}