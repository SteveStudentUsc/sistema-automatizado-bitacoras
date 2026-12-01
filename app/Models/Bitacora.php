<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bitacora extends Model
{
    use HasFactory;

    public const TURNOS = ['mañana' => 'Mañana', 'tarde' => 'Tarde', 'noche' => 'Noche'];
    public const TIPOS = [
        'operacion' => 'Operación',
        'novedad' => 'Novedad',
        'mantenimiento' => 'Mantenimiento',
        'incidente' => 'Incidente',
    ];
    public const ESTADOS = [
        'abierta' => 'Abierta',
        'en_proceso' => 'En proceso',
        'cerrada' => 'Cerrada',
    ];

    protected $fillable = [
        'equipo_id', 'user_id', 'fecha', 'turno', 'tipo',
        'titulo', 'descripcion', 'estado',
    ];

    protected function casts(): array
    {
        return ['fecha' => 'date'];
    }

    public function equipo(): BelongsTo
    {
        return $this->belongsTo(Equipo::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function auditorias(): HasMany
    {
        return $this->hasMany(Auditoria::class)->latest();
    }

    /**
     * Aplica los filtros de la consulta histórica y de los reportes.
     */
    public function scopeFiltros($query, array $filtros)
    {
        if (!empty($filtros['fecha_desde'])) {
            $query->whereDate('fecha', '>=', $filtros['fecha_desde']);
        }

        if (!empty($filtros['fecha_hasta'])) {
            $query->whereDate('fecha', '<=', $filtros['fecha_hasta']);
        }

        if (!empty($filtros['equipo_id'])) {
            $query->where('equipo_id', $filtros['equipo_id']);
        }

        if (!empty($filtros['tipo'])) {
            $query->where('tipo', $filtros['tipo']);
        }

        if (!empty($filtros['estado'])) {
            $query->where('estado', $filtros['estado']);
        }

        if (!empty($filtros['busqueda'])) {
            $busqueda = '%'.$filtros['busqueda'].'%';
            $query->where(function ($q) use ($busqueda) {
                $q->where('titulo', 'like', $busqueda)
                  ->orWhere('descripcion', 'like', $busqueda);
            });
        }

        return $query;
    }
}
