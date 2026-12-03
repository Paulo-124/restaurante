<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Autorizacion extends Model
{
    /** @use HasFactory<\Database\Factories\AutorizacionFactory> */
    use HasFactory;

    protected $table = 'autorizaciones';

    protected $fillable = [
        'tipo',
        'solicitado_por',
        'autorizado_por',
        'motivo',
        'comprobante_id',
        'pedido_item_id',
    ];

    public function solicitante(): BelongsTo
    {
        return $this->belongsTo(User::class, 'solicitado_por');
    }

    public function autorizador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'autorizado_por');
    }

    public function comprobante(): BelongsTo
    {
        return $this->belongsTo(Comprobante::class);
    }

    public function pedidoItem(): BelongsTo
    {
        return $this->belongsTo(PedidoItem::class);
    }
}