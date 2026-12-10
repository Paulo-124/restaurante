<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Builder;

class Pedido extends Model
{
    /** @use HasFactory<\Database\Factories\PedidoFactory> */
    use HasFactory;

    public const ESTADOS = [
        'abierto',
        'pagado',
        'anulado',
    ];

    protected $fillable = [
        'mesa_id',
        'user_id',
        'estado',
        'confirmado_en',
    ];

    protected function casts(): array
    {
        return [
            'confirmado_en' => 'datetime',
        ];
    }

    public function mesa(): BelongsTo
    {
        return $this->belongsTo(Mesa::class);
    }

    public function mesero(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(PedidoItem::class);
    }

    public function comprobante(): HasOne
    {
        return $this->hasOne(Comprobante::class);
    }

    public function calcularSubtotal(): float
    {
        return (float) $this->items()
            ->where('estado', '!=', 'cancelado')
            ->get()
            ->sum(fn($item) => $item->cantidad * (float) $item->precio_unitario);
    }

    public function esEditable(): bool
    {
        return $this->estado === 'abierto';
    }

    public function estaEnCocina(): bool
    {
        return $this->confirmado_en !== null;
    }

    public function puedeEnviarseACocina(): bool
    {
        return $this->esEditable()
            && ! $this->estaEnCocina()
            && $this->items()->where('estado', 'pendiente')->exists();
    }

    public function scopeAbiertos(Builder $consulta): void
    {
        $consulta->where('estado', 'abierto');
    }

    public function scopeVisiblesPara(Builder $consulta, User $usuario): void
    {
        if ($usuario->tieneRol('mesero')) {
            $consulta->where('user_id', $usuario->id);
        }
    }
}
