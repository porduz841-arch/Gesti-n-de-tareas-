<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tarea extends Model
{
    use HasFactory;

    /**
     * Los atributos que pueden ser asignados masivamente.
     * 
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'titulo',
        'descripcion',
        'estado',
        'categoria',
        'fecha_vencimiento',
        'prioridad',
    ];

    /**
     * Los atributos que deberían ser convertidos a tipos nativos.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'fecha_vencimiento' => 'date',
    ];

    /**
     * Obtener el nombre formateado del estado.
     */
    public function getEstadoFormateadoAttribute()
    {
        return match($this->estado) {
            'pendiente' => '⏳ Pendiente',
            'en progreso' => '🚀 En Progreso',
            'completada' => '✅ Completada',
            default => $this->estado,
        };
    }

    /**
     * Obtener el nombre formateado de la prioridad.
     */
    public function getPrioridadFormateadaAttribute()
    {
        return match($this->prioridad) {
            'baja' => '🟢 Baja',
            'media' => '🟡 Media',
            'alta' => '🔴 Alta',
            default => $this->prioridad,
        };
    }

    /**
     * Verificar si la tarea está vencida.
     */
    public function getEstaVencidaAttribute()
    {
        if (!$this->fecha_vencimiento) {
            return false;
        }

        return $this->fecha_vencimiento->isPast();
    }
}