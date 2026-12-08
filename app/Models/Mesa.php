<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Builder;

class Mesa extends Model
{
    /** @use HasFactory<\Database\Factories\MesaFactory> */
    use HasFactory;

    public const ESTADOS = [
        'libre',
        'ocupada',
        'en_espera_cuenta',
    ];

    public const CAPACIDAD_MAXIMA = 20;

    public const ETIQUETAS = [
        'libre'            => 'Libre',
        'ocupada'          => 'Ocupada',
        'en_espera_cuenta' => 'En espera de cuenta',
    ];

    protected $fillable = [
        'codigo',
        'capacidad',
        'estado',
        'activa',
    ];

    protected function casts(): array
    {
        return [
            'activa' => 'boolean',
        ];
    }

    public function pedidos(): HasMany
    {
        return $this->hasMany(Pedido::class);
    }

    public function pedidoActual(): HasOne
    {
        return $this->hasOne(Pedido::class)
            ->where('estado', 'abierto');
    }

    // Filtra únicamente las mesas activas.
    public function scopeActivas(Builder $consulta): void
    {
        $consulta->where('activa', true);
    }

    // Filtra las mesas por su estado.
    public function scopeDeEstado(Builder $consulta, ?string $estado): void
    {
        if ($estado) {
            $consulta->where('estado', $estado);
        }
    }

    // Busca mesas con capacidad suficiente para los comensales.
    public function scopeParaComensales(Builder $consulta, ?int $personas): void
    {
        if ($personas) {
            $consulta->where('capacidad', '>=', $personas);
        }
    }
}
