<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class PedidoItem extends Model
{
    /** @use HasFactory<\Database\Factories\PedidoItemFactory> */
    use HasFactory;

    public const ESTADOS = [
        'pendiente',
        'en_preparacion',
        'listo',
        'entregado',
        'cancelado',
    ];

    public const ETIQUETAS = [
        'pendiente' => 'Pendiente',
        'en_preparacion' => 'En preparación',
        'listo' => 'Listo para servir',
        'entregado' => 'Entregado',
        'cancelado' => 'Cancelado',
    ];

    public const TRANSICIONES = [
        'pendiente' => ['en_preparacion', 'cancelado'],
        'en_preparacion' => ['listo', 'cancelado'],
        'listo' => ['entregado'],
        'entregado' => [],
        'cancelado' => [],
    ];

    protected $fillable = [
        'pedido_id',
        'producto_id',
        'cantidad',
        'precio_unitario',
        'observacion',
        'estado',
    ];

    protected function casts(): array
    {
        return [
            'precio_unitario' => 'decimal:2',
        ];
    }

    public function pedido(): BelongsTo
    {
        return $this->belongsTo(Pedido::class);
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class);
    }

    public function transicionesPermitidas(): array
    {
        return self::TRANSICIONES[$this->estado] ?? [];
    }

    public function cancelablePorMesero(): bool
    {
        return $this->estado === 'pendiente';
    }

    public function importe(): float
    {
        return $this->cantidad * $this->precio_unitario;
    }

    public function scopeVigentes(Builder $consulta): void
    {
        $consulta->where('estado', '!=', 'cancelado');
    }
}
